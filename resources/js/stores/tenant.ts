import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '@/lib/api';

export interface Tenant {
    id: number;
    name: string;
    logo_path: string | null;
    status: string;
    subscription?: {
        plan_name: string;
        status: string;
        billing_cycle: string;
        ends_at: string | null;
    } | null;
}

export const useTenantStore = defineStore('tenant', () => {
    const tenant = ref<Tenant | null>(null);
    const loading = ref(false);

    const isActive = computed(() => tenant.value?.status === 'active');
    const planName = computed(() => tenant.value?.subscription?.plan_name ?? null);

    async function fetchTenant() {
        loading.value = true;
        try {
            const { data } = await api.get('/manager/subscription');
            // The subscription endpoint returns subscription info; company comes from auth.me
            // Store the subscription data into tenant
            if (tenant.value) {
                tenant.value.subscription = data;
            }
        } catch {
            // not subscribed yet — ignore
        } finally {
            loading.value = false;
        }
    }

    function setTenant(data: Tenant) {
        tenant.value = data;
    }

    return { tenant, loading, isActive, planName, fetchTenant, setTenant };
});
