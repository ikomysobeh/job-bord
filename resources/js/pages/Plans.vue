<template>
    <div style="padding:80px 24px;">
        <div style="max-width:960px; margin:0 auto; text-align:center;">
            <h1 style="font-size:42px; font-weight:900; margin:0 0 16px;">Simple, Transparent Pricing</h1>
            <p style="color:#555; font-size:16px; margin:0 0 60px;">Choose the plan that fits your hiring needs. Upgrade or downgrade anytime.</p>

            <div v-if="loadingPlans" style="color:#555; padding:60px 0;">Loading plans…</div>

            <div v-else style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:24px;">
                <div
                    v-for="plan in plans"
                    :key="plan.id"
                    :style="plan.is_highlighted ? 'background:#1a2a1a; border:2px solid #c8ff00;' : 'background:#141414; border:1px solid #1e1e1e;'"
                    style="border-radius:20px; padding:32px; text-align:left; display:flex; flex-direction:column; gap:20px;"
                >
                    <div>
                        <div v-if="plan.is_highlighted" style="background:#c8ff00; color:#0f0f0f; font-size:11px; font-weight:700; letter-spacing:2px; padding:4px 12px; border-radius:20px; display:inline-block; margin-bottom:12px;">MOST POPULAR</div>
                        <h2 style="font-size:22px; font-weight:800; margin:0 0 8px;">{{ plan.name }}</h2>
                        <p style="font-size:42px; font-weight:900; margin:0; color:#fff;">
                            ${{ plan.price_monthly ?? plan.monthly_price ?? plan.price }}<span style="font-size:16px; font-weight:400; color:#555;">/mo</span>
                        </p>
                        <p style="font-size:14px; color:#555; margin:8px 0 0;">{{ plan.description }}</p>
                    </div>
                    <ul style="list-style:none; margin:0; padding:0; display:flex; flex-direction:column; gap:12px; flex:1;">
                        <li
                            v-for="feature in planFeatureList(plan)"
                            :key="feature"
                            style="display:flex; align-items:center; gap:10px; font-size:14px; color:#ccc;"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#c8ff00" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ feature }}
                        </li>
                    </ul>
                    <button
                        :style="plan.is_highlighted ? 'background:#c8ff00; color:#0f0f0f;' : 'background:#1e1e1e; color:#fff;'"
                        style="width:100%; font-size:15px; font-weight:700; padding:14px; border-radius:10px; border:none; cursor:pointer; opacity:1; transition:opacity 0.2s;"
                        :disabled="subscribing === plan.id"
                        @click="selectPlan(plan)"
                    >
                        {{ subscribing === plan.id ? 'Redirecting…' : 'Get Started' }}
                    </button>
                </div>
            </div>

            <div v-if="errorMsg" style="margin-top:24px; color:#ff5050; font-size:14px;">{{ errorMsg }}</div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import api from '@/lib/api';

const router = useRouter();
const auth = useAuthStore();

const plans = ref<any[]>([]);
const loadingPlans = ref(true);
const subscribing = ref<number | null>(null);
const errorMsg = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get('/plans');
        plans.value = data.data ?? data;
    } catch {
        errorMsg.value = 'Failed to load plans.';
    } finally {
        loadingPlans.value = false;
    }
});

function planFeatureList(plan: any): string[] {
    const features = plan.features;
    if (!features) return [];
    if (Array.isArray(features)) return features;
    // features stored as object e.g. { max_active_jobs: 5, can_video: true }
    return Object.entries(features)
        .filter(([, v]) => v !== false && v !== 0 && v !== null)
        .map(([k, v]) => {
            const label = k.replace(/_/g, ' ');
            return v === true ? label : `${label}: ${v}`;
        });
}

async function selectPlan(plan: any) {
    errorMsg.value = '';

    if (!auth.isAuthenticated) {
        router.push('/login?redirect=plans');
        return;
    }

    if (!auth.isManager) {
        errorMsg.value = 'Only company manager accounts can subscribe to a plan. Please register as an employer.';
        return;
    }

    subscribing.value = plan.id;
    try {
        const { data } = await api.post('/manager/subscription/subscribe', {
            plan_id: plan.id,
            billing_cycle: 'monthly',
        });
        if (data.checkout_url) {
            window.location.href = data.checkout_url;
        } else {
            router.push('/manager/subscription');
        }
    } catch (e: any) {
        errorMsg.value = e.response?.data?.message ?? 'Subscription failed. Please try again.';
    } finally {
        subscribing.value = null;
    }
}
</script>
