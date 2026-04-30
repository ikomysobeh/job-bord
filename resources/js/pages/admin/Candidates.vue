<template>
  <div class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-6">Candidates</h1>

    <input v-model="search" type="text" placeholder="Search by name or email…" class="w-full max-w-sm bg-[#141414] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-[#c8ff00] mb-6" />

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <div v-else class="bg-[#141414] border border-[#1e1e1e] rounded-xl overflow-hidden">
      <table class="w-full">
        <thead>
          <tr class="border-b border-[#1e1e1e]">
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Name</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Email</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Title / Skills</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Resume</th>
            <th class="px-6 py-3 text-right text-xs text-gray-500 uppercase">Applications</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#1e1e1e]">
          <tr v-for="c in filtered" :key="c.id" class="hover:bg-[#1e1e1e] transition-colors">
            <td class="px-6 py-4">
              <div class="text-white font-medium">{{ c.name }}</div>
              <div v-if="c.candidate_profile?.location" class="text-gray-500 text-xs mt-0.5">{{ c.candidate_profile.location }}</div>
            </td>
            <td class="px-6 py-4 text-gray-400 text-sm">{{ c.email }}</td>
            <td class="px-6 py-4">
              <div v-if="c.candidate_profile?.title" class="text-gray-300 text-sm mb-1">{{ c.candidate_profile.title }}</div>
              <div class="flex flex-wrap gap-1">
                <span
                  v-for="skill in (c.candidate_profile?.skills ?? []).slice(0, 3)"
                  :key="skill"
                  class="px-2 py-0.5 bg-[#0f0f0f] border border-[#1e1e1e] text-gray-300 rounded text-xs"
                >{{ skill }}</span>
                <span v-if="(c.candidate_profile?.skills ?? []).length > 3" class="text-gray-600 text-xs self-center">
                  +{{ c.candidate_profile.skills.length - 3 }} more
                </span>
              </div>
            </td>
            <td class="px-6 py-4">
              <a
                v-if="c.candidate_profile?.resume_url"
                :href="c.candidate_profile.resume_url"
                target="_blank"
                class="inline-flex items-center gap-1 px-3 py-1 border border-[#c8ff00] text-[#c8ff00] rounded-lg text-xs hover:bg-[#c8ff00]/10 transition-colors"
              >
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download
              </a>
              <span v-else class="text-gray-600 text-xs">—</span>
            </td>
            <td class="px-6 py-4 text-right text-gray-300">{{ c.applications_count ?? 0 }}</td>
          </tr>
        </tbody>
      </table>
      <div v-if="!filtered.length" class="px-6 py-8 text-center text-gray-500 text-sm">No candidates found.</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import api from '@/lib/api';

const candidates = ref<any[]>([]);
const loading = ref(true);
const search = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/candidates');
        candidates.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

const filtered = computed(() => {
    if (!search.value) return candidates.value;
    const q = search.value.toLowerCase();
    return candidates.value.filter(
        (c) => c.name?.toLowerCase().includes(q) || c.email?.toLowerCase().includes(q)
    );
});
</script>
