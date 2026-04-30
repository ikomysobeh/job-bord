<template>
  <div class="max-w-3xl mx-auto px-4 py-12">
    <router-link :to="{ name: 'candidate.applications' }" class="text-gray-400 hover:text-[#c8ff00] text-sm flex items-center gap-1 mb-6">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      Back to applications
    </router-link>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <template v-else-if="app">
      <!-- Header -->
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 mb-6">
        <div class="flex items-start justify-between gap-4">
          <div>
            <h1 class="text-xl font-bold text-white">{{ app.job?.title }}</h1>
            <p class="text-gray-400 text-sm mt-1">{{ app.job?.company?.name ?? '' }}</p>
          </div>
          <span
            class="px-3 py-1 rounded-full text-xs font-semibold capitalize"
            :class="statusClass(app.status)"
          >{{ app.status }}</span>
        </div>
        <div class="mt-4 flex items-center gap-6 text-sm text-gray-400">
          <span>Applied {{ formatDate(app.created_at) }}</span>
          <span v-if="app.match_score !== null">Match score: <strong class="text-[#c8ff00]">{{ app.match_score }}%</strong></span>
        </div>
      </div>

      <!-- Cover letter -->
      <div v-if="app.cover_letter" class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 mb-6">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-3">Cover Letter</h2>
        <p class="text-gray-300 whitespace-pre-wrap">{{ app.cover_letter }}</p>
      </div>

      <!-- Answers -->
      <div v-if="app.answers?.length" class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 mb-6">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-4">Screening Answers</h2>
        <div class="space-y-4">
          <div v-for="a in app.answers" :key="a.id">
            <p class="text-gray-400 text-sm">{{ a.question?.question }}</p>
            <p class="text-white mt-1">{{ a.answer }}</p>
          </div>
        </div>
      </div>

      <!-- Interview room link -->
      <div v-if="app.interview_room && app.candidate_id === authStore.user?.id" class="bg-[#141414] border border-[#c8ff00]/30 rounded-xl p-6">
        <h2 class="text-sm font-semibold text-[#c8ff00] uppercase tracking-wide mb-3">Interview</h2>
        <p class="text-gray-300 text-sm mb-4">
          Scheduled for {{ formatDate(app.interview_room.scheduled_at) }}
        </p>
        <router-link
          :to="{ name: 'candidate.interview', params: { roomId: app.interview_room.id } }"
          class="inline-block px-5 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg hover:bg-[#b8ef00] transition-colors"
        >
          Join Interview
        </router-link>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import api from '@/lib/api';
import { useAuthStore } from '@/stores/auth';

const route = useRoute();
const authStore = useAuthStore();
const app = ref<any>(null);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get(`/candidate/applications/${route.params.id}`);
        app.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

function statusClass(status: string) {
    const map: Record<string, string> = {
        pending: 'bg-yellow-500/10 text-yellow-400',
        viewed: 'bg-blue-500/10 text-blue-400',
        shortlisted: 'bg-[#c8ff00]/10 text-[#c8ff00]',
        rejected: 'bg-red-500/10 text-red-400',
        hired: 'bg-green-500/10 text-green-400',
    };
    return map[status] ?? 'bg-gray-500/10 text-gray-400';
}

function formatDate(iso: string | null) {
    if (!iso) return 'TBD';
    return new Date(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}
</script>
