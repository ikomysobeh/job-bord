<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class SubscriptionService
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function getPlans(): \Illuminate\Database\Eloquent\Collection
    {
        return SubscriptionPlan::all();
    }

    // ─── Find or create a Stripe Customer for the company ────────────────────
    private function findOrCreateStripeCustomer(Company $company): string
    {
        if ($company->stripe_customer_id) {
            return $company->stripe_customer_id;
        }

        $customer = $this->stripe->customers->create([
            'name'     => $company->name,
            'metadata' => ['company_id' => $company->id],
        ]);

        $company->update(['stripe_customer_id' => $customer->id]);

        return $customer->id;
    }

    // ─── Subscribe: create a Stripe Checkout Session ─────────────────────────
    public function subscribe(Company $company, array $data): string
    {
        $plan         = SubscriptionPlan::findOrFail($data['plan_id']);
        $isYearly     = ($data['billing_cycle'] ?? 'monthly') === 'yearly';
        $customerId   = $this->findOrCreateStripeCustomer($company);

        // Prefer pre-created Stripe Price IDs; fall back to inline price_data
        $priceId = $isYearly
            ? $plan->stripe_yearly_price_id
            : $plan->stripe_monthly_price_id;

        $lineItem = $priceId
            ? ['price' => $priceId, 'quantity' => 1]
            : [
                'price_data' => [
                    'currency'       => 'usd',
                    'product_data'   => ['name' => $plan->name . ' Plan'],
                    'unit_amount'    => ($isYearly ? $plan->price_yearly : $plan->price_monthly) * 100,
                    'recurring'      => ['interval' => $isYearly ? 'year' : 'month'],
                ],
                'quantity' => 1,
            ];

        $session = $this->stripe->checkout->sessions->create([
            'customer'    => $customerId,
            'mode'        => 'subscription',
            'line_items'  => [$lineItem],
            'metadata'    => [
                'company_id'    => $company->id,
                'plan_id'       => $plan->id,
                'billing_cycle' => $data['billing_cycle'] ?? 'monthly',
            ],
            'success_url' => config('app.frontend_url') . '/billing/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => config('app.frontend_url') . '/billing/cancel',
        ]);

        return $session->url;
    }

    // ─── Cancel the active subscription ──────────────────────────────────────
    public function cancel(Company $company): void
    {
        $subscription = $this->show($company);

        if (!$subscription) {
            return;
        }

        if ($subscription->stripe_subscription_id) {
            // Cancel at period end so the manager keeps access until the end of their billing cycle
            $this->stripe->subscriptions->update($subscription->stripe_subscription_id, [
                'cancel_at_period_end' => true,
            ]);
        }

        $subscription->update(['status' => 'cancelled']);
    }

    // ─── Generate a Stripe Billing Portal session URL ────────────────────────
    public function billingPortalUrl(Company $company): string
    {
        $customerId = $company->stripe_customer_id;

        if (!$customerId) {
            throw new \RuntimeException('No Stripe customer found for this company.');
        }

        $session = $this->stripe->billingPortal->sessions->create([
            'customer'   => $customerId,
            'return_url' => config('app.frontend_url') . '/manager/subscription',
        ]);

        return $session->url;
    }

    // ─── Webhook handler ─────────────────────────────────────────────────────
    public function handleWebhook(array $payload): void
    {
        $eventType = $payload['type'] ?? null;

        match ($eventType) {
            'checkout.session.completed'     => $this->onCheckoutCompleted($payload['data']['object']),
            'customer.subscription.updated'  => $this->onSubscriptionUpdated($payload['data']['object']),
            'customer.subscription.deleted'  => $this->onSubscriptionDeleted($payload['data']['object']),
            'invoice.payment_failed'         => $this->onPaymentFailed($payload['data']['object']),
            default                          => null,
        };
    }

    private function onCheckoutCompleted(array $session): void
    {
        $companyId    = $session['metadata']['company_id'] ?? null;
        $planId       = $session['metadata']['plan_id'] ?? null;
        $billingCycle = $session['metadata']['billing_cycle'] ?? 'monthly';

        if (!$companyId || !$planId) return;

        $company = Company::find($companyId);
        if (!$company) return;

        // Persist Stripe customer ID if we don't have it yet
        $stripeCustomerId = $session['customer'] ?? null;
        if ($stripeCustomerId && !$company->stripe_customer_id) {
            $company->update(['stripe_customer_id' => $stripeCustomerId]);
        }

        Subscription::updateOrCreate(
            ['company_id' => $company->id],
            [
                'plan_id'                  => $planId,
                'status'                   => 'active',
                'billing_cycle'            => $billingCycle,
                'starts_at'                => now(),
                'ends_at'                  => $billingCycle === 'yearly' ? now()->addYear() : now()->addMonth(),
                'stripe_subscription_id'   => $session['subscription'] ?? null,
                'stripe_customer_id'       => $stripeCustomerId,
            ]
        );

        $company->update(['status' => 'active']);
    }

    private function onSubscriptionUpdated(array $stripeSub): void
    {
        $subscription = Subscription::where('stripe_subscription_id', $stripeSub['id'])->first();
        if (!$subscription) return;

        $status = match ($stripeSub['status']) {
            'active', 'trialing'             => 'active',
            'canceled', 'incomplete_expired' => 'cancelled',
            default                          => 'expired',
        };

        $endsAt = isset($stripeSub['current_period_end'])
            ? \Carbon\Carbon::createFromTimestamp($stripeSub['current_period_end'])
            : null;

        $subscription->update([
            'status'  => $status,
            'ends_at' => $endsAt,
        ]);

        // Suspend the company if the subscription is no longer active
        if ($status !== 'active') {
            optional($subscription->company)->update(['status' => 'suspended']);
        }
    }

    private function onSubscriptionDeleted(array $stripeSub): void
    {
        $subscription = Subscription::where('stripe_subscription_id', $stripeSub['id'])->first();
        if (!$subscription) return;

        $subscription->update(['status' => 'cancelled', 'ends_at' => now()]);
        optional($subscription->company)->update(['status' => 'suspended']);
    }

    private function onPaymentFailed(array $invoice): void
    {
        $stripeSubId = $invoice['subscription'] ?? null;
        if (!$stripeSubId) return;

        $subscription = Subscription::where('stripe_subscription_id', $stripeSubId)->first();
        if (!$subscription) return;

        $subscription->update(['status' => 'expired']);
        optional($subscription->company)->update(['status' => 'suspended']);

        Log::warning('Stripe payment failed', [
            'company_id'      => $subscription->company_id,
            'subscription_id' => $stripeSubId,
            'invoice_id'      => $invoice['id'] ?? null,
        ]);
    }

    // ─── Show active subscription ─────────────────────────────────────────────
    public function show(Company $company): ?Subscription
    {
        return Subscription::with('plan')
            ->where('company_id', $company->id)
            ->where('status', 'active')
            ->latest()
            ->first();
    }
}
