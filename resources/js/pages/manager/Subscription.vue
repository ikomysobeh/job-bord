<template>
  <div style="padding:48px 24px;">
    <div style="max-width:900px; margin:0 auto;">
      <h1 style="font-size:28px; font-weight:800; margin:0 0 32px; color:#fff;">Subscription</h1>

      <!-- Current plan card -->
      <div v-if="currentSub" style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:28px; margin-bottom:32px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
          <div>
            <p style="font-size:11px; color:#555; text-transform:uppercase; letter-spacing:1px; margin:0 0 6px;">Current Plan</p>
            <h2 style="font-size:22px; font-weight:800; color:#fff; margin:0 0 6px;">{{ currentSub.plan?.name ?? 'Active Plan' }}</h2>
            <p style="font-size:13px; color:#666; margin:0; text-transform:capitalize;">
              {{ currentSub.billing_cycle }} billing
              <span v-if="currentSub.ends_at"> · renews {{ formatDate(currentSub.ends_at) }}</span>
            </p>
          </div>
          <span style="padding:6px 16px; background:rgba(200,255,0,0.1); color:#c8ff00; border-radius:9999px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">
            {{ currentSub.status }}
          </span>
        </div>

        <!-- Action buttons -->
        <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
          <button
            @click="openPortal"
            :disabled="portalLoading"
            style="background:#1e1e1e; color:#fff; border:1px solid #2a2a2a; font-size:13px; font-weight:600; padding:10px 20px; border-radius:10px; cursor:pointer;"
          >
            {{ portalLoading ? 'Loading…' : 'Manage Billing' }}
          </button>
          <button
            v-if="currentSub.status === 'active'"
            @click="confirmCancel"
            :disabled="cancelling"
            style="background:transparent; color:#f87171; border:1px solid rgba(248,113,113,0.3); font-size:13px; font-weight:600; padding:10px 20px; border-radius:10px; cursor:pointer;"
          >
            {{ cancelling ? 'Cancelling…' : 'Cancel Plan' }}
          </button>
        </div>

        <p v-if="actionError" style="color:#f87171; font-size:13px; margin:12px 0 0;">{{ actionError }}</p>
      </div>

      <!-- No subscription notice -->
      <div v-else-if="!loadingPlans" style="background:#141414; border:1px dashed #2a2a2a; border-radius:16px; padding:28px; margin-bottom:32px; text-align:center;">
        <p style="color:#555; font-size:14px; margin:0;">You don't have an active subscription yet. Choose a plan below.</p>
      </div>

      <!-- Plans grid -->
      <h2 style="font-size:18px; font-weight:700; color:#fff; margin:0 0 20px;">{{ currentSub ? 'Upgrade / Change Plan' : 'Choose a Plan' }}</h2>

      <div v-if="loadingPlans" style="color:#555; padding:60px 0; text-align:center;">Loading plans…</div>

      <div v-else style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:16px; margin-bottom:28px;">
        <div
          v-for="plan in plans"
          :key="plan.id"
          @click="selectedPlan = plan.id"
          :style="selectedPlan === plan.id
            ? 'border:2px solid #c8ff00; background:#1a2000;'
            : 'border:1px solid #1e1e1e; background:#141414;'"
          style="border-radius:14px; padding:24px; cursor:pointer; transition:border 0.15s;"
        >
          <h3 style="font-size:16px; font-weight:700; color:#fff; margin:0 0 10px;">{{ plan.name }}</h3>
          <p style="font-size:28px; font-weight:900; color:#fff; margin:0 0 4px;">
            ${{ billing === 'monthly' ? plan.price_monthly : plan.price_yearly }}
            <span style="font-size:13px; font-weight:400; color:#555;">/{{ billing === 'monthly' ? 'mo' : 'yr' }}</span>
          </p>
        </div>
      </div>

      <!-- Billing cycle toggle -->
      <div style="display:flex; gap:8px; margin-bottom:20px;">
        <button
          @click="billing = 'monthly'"
          :style="billing === 'monthly' ? 'background:#c8ff00; color:#0f0f0f;' : 'background:#1e1e1e; color:#ccc;'"
          style="font-size:13px; font-weight:600; padding:8px 20px; border-radius:8px; border:none; cursor:pointer;"
        >Monthly</button>
        <button
          @click="billing = 'yearly'"
          :style="billing === 'yearly' ? 'background:#c8ff00; color:#0f0f0f;' : 'background:#1e1e1e; color:#ccc;'"
          style="font-size:13px; font-weight:600; padding:8px 20px; border-radius:8px; border:none; cursor:pointer;"
        >Yearly <span style="font-size:11px; opacity:0.7;">(-20%)</span></button>
      </div>

      <button
        :disabled="!selectedPlan || submitting"
        @click="subscribe"
        style="background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px 36px; border-radius:12px; border:none; cursor:pointer; opacity:1; transition:opacity 0.15s;"
        :style="(!selectedPlan || submitting) ? 'opacity:0.4; cursor:not-allowed;' : ''"
      >
        {{ submitting ? 'Redirecting to Stripe…' : 'Subscribe & Checkout' }}
      </button>

      <p v-if="errorMsg" style="color:#f87171; font-size:13px; margin:12px 0 0;">{{ errorMsg }}</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import api from '@/lib/api';

const plans      = ref<any[]>([]);
const currentSub = ref<any>(null);
const loadingPlans = ref(true);
const selectedPlan = ref<number | null>(null);
const billing    = ref<'monthly' | 'yearly'>('monthly');
const submitting = ref(false);
const errorMsg   = ref('');

// Cancel
const cancelling  = ref(false);
// Portal
const portalLoading = ref(false);
const actionError   = ref('');

onMounted(async () => {
    const [plansRes, subRes] = await Promise.allSettled([
        api.get('/plans'),
        api.get('/manager/subscription'),
    ]);
    if (plansRes.status === 'fulfilled') plans.value = plansRes.value.data.data ?? plansRes.value.data;
    if (subRes.status === 'fulfilled')  currentSub.value = subRes.value.data;
    loadingPlans.value = false;
});

async function subscribe() {
    if (!selectedPlan.value) return;
    submitting.value = true;
    errorMsg.value   = '';
    try {
        const { data } = await api.post('/manager/subscription/subscribe', {
            plan_id:       selectedPlan.value,
            billing_cycle: billing.value,
        });
        if (data.checkout_url) {
            window.location.href = data.checkout_url;
        }
    } catch (e: any) {
        errorMsg.value = e.response?.data?.message ?? 'Subscription failed.';
    } finally {
        submitting.value = false;
    }
}

async function confirmCancel() {
    if (!confirm('Cancel your subscription? You will keep access until the end of the current billing period.')) return;
    cancelling.value  = true;
    actionError.value = '';
    try {
        await api.post('/manager/subscription/cancel');
        if (currentSub.value) currentSub.value.status = 'cancelled';
    } catch (e: any) {
        actionError.value = e.response?.data?.message ?? 'Failed to cancel.';
    } finally {
        cancelling.value = false;
    }
}

async function openPortal() {
    portalLoading.value = true;
    actionError.value   = '';
    try {
        const { data } = await api.get('/manager/subscription/portal');
        if (data.url) window.location.href = data.url;
    } catch (e: any) {
        actionError.value = e.response?.data?.message ?? 'Failed to open billing portal.';
    } finally {
        portalLoading.value = false;
    }
}

function formatDate(iso: string) {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
}
</script>
