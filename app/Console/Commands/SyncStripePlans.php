<?php

namespace App\Console\Commands;

use App\Models\SubscriptionPlan;
use Illuminate\Console\Command;
use Stripe\StripeClient;

class SyncStripePlans extends Command
{
    protected $signature   = 'stripe:sync-plans';
    protected $description = 'Create Stripe Products and Prices for each subscription plan and store the price IDs.';

    public function handle(): int
    {
        $secret = config('services.stripe.secret');

        if (!$secret) {
            $this->error('STRIPE_SECRET is not set in your .env file.');
            return self::FAILURE;
        }

        $stripe = new StripeClient($secret);
        $plans  = SubscriptionPlan::all();

        if ($plans->isEmpty()) {
            $this->warn('No subscription plans found. Run the database seeder first.');
            return self::FAILURE;
        }

        foreach ($plans as $plan) {
            $this->info("Syncing plan: {$plan->name}");

            // Create (or reuse) a Stripe Product
            $product = $stripe->products->create([
                'name'     => $plan->name . ' Plan',
                'metadata' => ['plan_id' => $plan->id],
            ]);

            // Monthly price
            $monthlyPrice = $stripe->prices->create([
                'product'     => $product->id,
                'currency'    => 'usd',
                'unit_amount' => $plan->price_monthly * 100,
                'recurring'   => ['interval' => 'month'],
                'metadata'    => ['plan_id' => $plan->id, 'cycle' => 'monthly'],
            ]);

            // Yearly price
            $yearlyPrice = $stripe->prices->create([
                'product'     => $product->id,
                'currency'    => 'usd',
                'unit_amount' => $plan->price_yearly * 100,
                'recurring'   => ['interval' => 'year'],
                'metadata'    => ['plan_id' => $plan->id, 'cycle' => 'yearly'],
            ]);

            $plan->update([
                'stripe_monthly_price_id' => $monthlyPrice->id,
                'stripe_yearly_price_id'  => $yearlyPrice->id,
            ]);

            $this->line("  Monthly price: {$monthlyPrice->id}");
            $this->line("  Yearly price:  {$yearlyPrice->id}");
        }

        $this->newLine();
        $this->info('All plans synced with Stripe.');

        return self::SUCCESS;
    }
}
