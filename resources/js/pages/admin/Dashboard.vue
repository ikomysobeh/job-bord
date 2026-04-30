<template>
  <div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-8">Admin Dashboard</h1>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <template v-else>
      <!-- KPI cards -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        <div
          v-for="kpi in kpis"
          :key="kpi.label"
          class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-5"
        >
          <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">{{ kpi.label }}</p>
          <p class="text-3xl font-bold text-white">{{ kpi.value ?? '—' }}</p>
        </div>
      </div>

      <!-- Quick links -->
      <div class="grid md:grid-cols-3 gap-4">
        <router-link
          v-for="link in links"
          :key="link.name"
          :to="{ name: link.route }"
          class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-5 hover:border-[#c8ff00] transition-colors group"
        >
          <p class="font-semibold text-white group-hover:text-[#c8ff00] transition-colors">{{ link.name }}</p>
          <p class="text-sm text-gray-400 mt-1">{{ link.desc }}</p>
        </router-link>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import api from '@/lib/api';

const loading = ref(true);
const stats = ref<any>({});

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/dashboard');
        stats.value = data;
    } finally {
        loading.value = false;
    }
});

const kpis = computed(() => [
    { label: 'Companies', value: stats.value.total_companies },
    { label: 'Candidates', value: stats.value.total_candidates },
    { label: 'Jobs', value: stats.value.total_jobs },
    { label: 'Applications', value: stats.value.total_applications },
]);

const links = [
    { name: 'Companies', desc: 'Manage tenants and their status', route: 'admin.companies' },
    { name: 'Candidates', desc: 'Browse all registered candidates', route: 'admin.candidates' },
    { name: 'Jobs', desc: 'View all job listings on the platform', route: 'admin.jobs' },
    { name: 'Plans', desc: 'Manage subscription plans and pricing', route: 'admin.plans' },
    { name: 'Audit Log', desc: 'Review all admin actions', route: 'admin.audit' },
];
</script>
