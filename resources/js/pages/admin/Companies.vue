<template>
  <div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-6">Companies</h1>

    <!-- Filters -->
    <div class="flex gap-3 mb-6">
      <input v-model="search" type="text" placeholder="Search…" class="flex-1 bg-[#141414] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-[#c8ff00]" />
      <select v-model="statusFilter" class="bg-[#141414] border border-[#1e1e1e] rounded-lg px-3 py-2 text-white focus:outline-none focus:border-[#c8ff00]">
        <option value="">All Statuses</option>
        <option value="active">Active</option>
        <option value="suspended">Suspended</option>
        <option value="pending">Pending</option>
      </select>
    </div>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <div v-else class="bg-[#141414] border border-[#1e1e1e] rounded-xl overflow-hidden">
      <table class="w-full">
        <thead>
          <tr class="border-b border-[#1e1e1e]">
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Company</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Status</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Plan</th>
            <th class="px-6 py-3 text-right text-xs text-gray-500 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#1e1e1e]">
          <tr v-for="c in filteredCompanies" :key="c.id" class="hover:bg-[#1e1e1e] transition-colors">
            <td class="px-6 py-4">
              <p class="text-white font-medium">{{ c.name }}</p>
              <p class="text-xs text-gray-500">{{ c.website }}</p>
            </td>
            <td class="px-6 py-4">
              <span class="px-2 py-0.5 rounded-full text-xs capitalize" :class="statusClass(c.status)">{{ c.status }}</span>
            </td>
            <td class="px-6 py-4 text-gray-300 text-sm">{{ c.subscription?.plan?.name ?? '—' }}</td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button
                  v-if="c.status !== 'suspended'"
                  class="px-3 py-1 text-xs border border-red-500/40 text-red-400 rounded hover:bg-red-500/10 transition-colors"
                  @click="updateStatus(c, 'suspended')"
                >Suspend</button>
                <button
                  v-else
                  class="px-3 py-1 text-xs border border-[#c8ff00]/40 text-[#c8ff00] rounded hover:bg-[#c8ff00]/10 transition-colors"
                  @click="updateStatus(c, 'active')"
                >Activate</button>
                <button
                  class="px-3 py-1 text-xs border border-[#1e1e1e] text-gray-400 rounded hover:border-gray-500 transition-colors"
                  @click="impersonate(c)"
                >Impersonate</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="!filteredCompanies.length" class="px-6 py-8 text-center text-gray-500 text-sm">No companies found.</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import api from '@/lib/api';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const companies = ref<any[]>([]);
const loading = ref(true);
const search = ref('');
const statusFilter = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/companies');
        companies.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

const filteredCompanies = computed(() => {
    return companies.value.filter((c) => {
        const matchSearch = !search.value || c.name.toLowerCase().includes(search.value.toLowerCase());
        const matchStatus = !statusFilter.value || c.status === statusFilter.value;
        return matchSearch && matchStatus;
    });
});

async function updateStatus(company: any, status: string) {
    let reason: string | null = null;
    if (status === 'suspended') {
        reason = prompt('Enter a reason for suspending this company:');
        if (reason === null) return; // user cancelled
        if (!reason.trim()) {
            alert('A reason is required to suspend a company.');
            return;
        }
    }
    try {
        await api.put(`/admin/companies/${company.id}/status`, { status, reason });
        company.status = status;
    } catch (e: any) {
        alert(e.response?.data?.message ?? 'Failed.');
    }
}

async function impersonate(company: any) {
    try {
        const { data } = await api.post(`/admin/companies/${company.id}/impersonate`);
        // Save the current admin token so we can restore it later
        const currentToken = localStorage.getItem('auth_token');
        if (currentToken) {
            localStorage.setItem('impersonation_original_token', currentToken);
        }
        localStorage.setItem('auth_token', data.token);
        window.location.href = '/manager/dashboard';
    } catch (e: any) {
        alert(e.response?.data?.message ?? 'Impersonation failed.');
    }
}

function statusClass(status: string) {
    const map: Record<string, string> = {
        active: 'bg-[#c8ff00]/10 text-[#c8ff00]',
        suspended: 'bg-red-500/10 text-red-400',
        pending: 'bg-yellow-500/10 text-yellow-400',
    };
    return map[status] ?? 'bg-gray-500/10 text-gray-400';
}
</script>
