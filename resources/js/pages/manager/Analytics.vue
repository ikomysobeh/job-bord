<template>
  <div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-8">Analytics</h1>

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
          <p class="text-3xl font-bold text-white">{{ kpi.value }}</p>
          <p v-if="kpi.sub" class="text-xs text-gray-400 mt-1">{{ kpi.sub }}</p>
        </div>
      </div>

      <!-- Top jobs table -->
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#1e1e1e]">
          <h2 class="font-semibold text-white">Top Jobs by Applications</h2>
        </div>
        <table class="w-full">
          <thead>
            <tr class="border-b border-[#1e1e1e]">
              <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Job Title</th>
              <th class="px-6 py-3 text-right text-xs text-gray-500 uppercase">Applications</th>
              <th class="px-6 py-3 text-right text-xs text-gray-500 uppercase">Avg Score</th>
              <th class="px-6 py-3 text-right text-xs text-gray-500 uppercase">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#1e1e1e]">
            <tr v-for="job in topJobs" :key="job.id" class="hover:bg-[#1e1e1e] transition-colors">
              <td class="px-6 py-4 text-white">{{ job.title }}</td>
              <td class="px-6 py-4 text-right text-gray-300">{{ job.applications_count }}</td>
              <td class="px-6 py-4 text-right">
                <span class="text-[#c8ff00]">{{ job.avg_score ?? 'N/A' }}%</span>
              </td>
              <td class="px-6 py-4 text-right">
                <span
                  class="px-2 py-0.5 rounded-full text-xs capitalize"
                  :class="job.status === 'published' ? 'bg-[#c8ff00]/10 text-[#c8ff00]' : 'bg-gray-500/10 text-gray-400'"
                >{{ job.status }}</span>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-if="!topJobs.length" class="px-6 py-8 text-center text-gray-500 text-sm">No job data yet.</div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import api from '@/lib/api';

const loading = ref(true);
const stats = ref<any>({});
const jobs = ref<any[]>([]);

onMounted(async () => {
    try {
        const [dashRes, jobsRes] = await Promise.all([
            api.get('/manager/dashboard'),
            api.get('/manager/jobs'),
        ]);
        stats.value = dashRes.data;
        jobs.value = (jobsRes.data.data ?? jobsRes.data).sort(
            (a: any, b: any) => (b.applications_count ?? 0) - (a.applications_count ?? 0)
        );
    } finally {
        loading.value = false;
    }
});

const kpis = computed(() => [
    { label: 'Total Jobs', value: stats.value.total_jobs ?? jobs.value.length },
    { label: 'Total Applications', value: stats.value.total_applications ?? '—' },
    { label: 'Shortlisted', value: stats.value.shortlisted ?? '—' },
    { label: 'Hired', value: stats.value.hired ?? '—' },
]);

const topJobs = computed(() => jobs.value.slice(0, 10));
</script>
