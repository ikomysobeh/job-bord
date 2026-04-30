<template>
  <div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-6">All Jobs</h1>

    <div class="flex gap-3 mb-6">
      <input v-model="search" type="text" placeholder="Search…" class="flex-1 bg-[#141414] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-[#c8ff00]" />
      <select v-model="statusFilter" class="bg-[#141414] border border-[#1e1e1e] rounded-lg px-3 py-2 text-white focus:outline-none focus:border-[#c8ff00]">
        <option value="">All Statuses</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
        <option value="closed">Closed</option>
      </select>
    </div>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <div v-else class="bg-[#141414] border border-[#1e1e1e] rounded-xl overflow-hidden">
      <table class="w-full">
        <thead>
          <tr class="border-b border-[#1e1e1e]">
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Title</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Company</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Status</th>
            <th class="px-6 py-3 text-right text-xs text-gray-500 uppercase">Applications</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#1e1e1e]">
          <tr v-for="job in filtered" :key="job.id" class="hover:bg-[#1e1e1e] transition-colors">
            <td class="px-6 py-4 text-white">{{ job.title }}</td>
            <td class="px-6 py-4 text-gray-400 text-sm">{{ job.company?.name ?? '—' }}</td>
            <td class="px-6 py-4">
              <span class="px-2 py-0.5 rounded-full text-xs capitalize" :class="statusClass(job.status)">{{ job.status }}</span>
            </td>
            <td class="px-6 py-4 text-right text-gray-300">{{ job.applications_count ?? 0 }}</td>
          </tr>
        </tbody>
      </table>
      <div v-if="!filtered.length" class="px-6 py-8 text-center text-gray-500 text-sm">No jobs found.</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import api from '@/lib/api';

const jobs = ref<any[]>([]);
const loading = ref(true);
const search = ref('');
const statusFilter = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/jobs');
        jobs.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

const filtered = computed(() => {
    return jobs.value.filter((j) => {
        const matchSearch = !search.value || j.title?.toLowerCase().includes(search.value.toLowerCase());
        const matchStatus = !statusFilter.value || j.status === statusFilter.value;
        return matchSearch && matchStatus;
    });
});

function statusClass(status: string) {
    const map: Record<string, string> = {
        published: 'bg-[#c8ff00]/10 text-[#c8ff00]',
        draft: 'bg-yellow-500/10 text-yellow-400',
        closed: 'bg-gray-500/10 text-gray-400',
    };
    return map[status] ?? 'bg-gray-500/10 text-gray-400';
}
</script>
