<template>
  <div class="max-w-4xl mx-auto px-4 py-12">
    <router-link :to="{ name: 'manager.applications' }" class="text-gray-400 hover:text-[#c8ff00] text-sm flex items-center gap-1 mb-6">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      Back
    </router-link>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <template v-else-if="app">
      <!-- Header -->
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 mb-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
          <div>
            <h1 class="text-xl font-bold text-white">{{ app.candidate?.name ?? 'Candidate' }}</h1>
            <p v-if="app.candidate?.title" class="text-gray-400 text-sm mt-0.5">{{ app.candidate.title }}</p>
            <p class="text-gray-500 text-sm mt-1">Applied for <strong class="text-white">{{ app.job?.title }}</strong></p>
          </div>
          <div class="flex items-center gap-3">
            <a
              v-if="app.candidate?.resume_url"
              :href="app.candidate.resume_url"
              target="_blank"
              class="px-4 py-2 border border-[#c8ff00] text-[#c8ff00] rounded-lg text-sm hover:bg-[#c8ff00]/10 transition-colors"
            >View Resume</a>

            <select
              v-model="selectedStatus"
              class="bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-[#c8ff00]"
              @change="updateStatus"
            >
              <option value="pending">Pending</option>
              <option value="viewed">Viewed</option>
              <option value="shortlisted">Shortlisted</option>
              <option value="rejected">Rejected</option>
              <option value="hired">Hired</option>
            </select>
          </div>
        </div>

        <div class="mt-4 flex items-center gap-6 text-sm text-gray-400">
          <span>Match score: <strong class="text-[#c8ff00]">{{ app.match_score ?? 'N/A' }}%</strong></span>
        </div>
      </div>

      <!-- AI Score Card -->
      <AiScoreCard
        :fit-score="app.ai_fit_score ?? null"
        :strengths="app.ai_strengths ?? []"
        :concerns="app.ai_concerns ?? []"
        :recommendation="app.ai_recommendation ?? null"
        :summary="app.ai_summary ?? null"
        :loading="false"
      />

      <!-- Candidate Profile -->
      <div v-if="app.candidate" class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 mb-6">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-4">Candidate Profile</h2>

        <p class="text-gray-500 text-sm italic" v-if="!app.candidate.bio && !app.candidate.skills?.length && !app.candidate.location">
          No profile information provided.
        </p>

        <p v-if="app.candidate.bio" class="text-gray-300 text-sm leading-relaxed mb-4">{{ app.candidate.bio }}</p>

        <!-- Skills chips (manual) -->
        <div v-if="app.candidate.skills?.length" class="flex flex-wrap gap-2 mb-4">
          <span
            v-for="skill in app.candidate.skills"
            :key="skill"
            class="px-3 py-1 bg-[#0f0f0f] border border-[#1e1e1e] rounded-full text-xs text-gray-300"
          >{{ skill }}</span>
        </div>

        <!-- AI-parsed skills -->
        <div v-if="app.candidate.ai_skills?.length" class="mb-4">
          <p class="text-xs text-[#c8ff00] uppercase tracking-wide mb-2">AI-Detected Skills</p>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="skill in app.candidate.ai_skills"
              :key="skill"
              class="px-3 py-1 bg-[#c8ff00]/5 border border-[#c8ff00]/20 rounded-full text-xs text-[#c8ff00]"
            >{{ skill }}</span>
          </div>
          <p v-if="app.candidate.ai_experience_years != null" class="text-xs text-gray-500 mt-2">
            Est. experience: <strong class="text-gray-300">{{ app.candidate.ai_experience_years }} yr{{ app.candidate.ai_experience_years !== 1 ? 's' : '' }}</strong>
          </p>
        </div>

        <!-- Badges row -->
        <div class="flex flex-wrap gap-3 mb-4">
          <span v-if="app.candidate.location" class="flex items-center gap-1 text-sm text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            {{ app.candidate.location }}
          </span>
          <span v-if="app.candidate.experience_level" class="px-2 py-0.5 bg-[#c8ff00]/10 text-[#c8ff00] rounded-full text-xs capitalize">{{ app.candidate.experience_level }}</span>
          <span v-if="app.candidate.expected_salary" class="px-2 py-0.5 bg-[#1e1e1e] text-gray-300 rounded-full text-xs">{{ app.candidate.expected_salary }}</span>
        </div>

        <!-- External links -->
        <div class="flex flex-wrap gap-4 text-sm">
          <a v-if="app.candidate.linkedin_url" :href="app.candidate.linkedin_url" target="_blank" rel="noopener noreferrer"
             class="text-[#c8ff00] hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
            LinkedIn
          </a>
          <a v-if="app.candidate.github_url" :href="app.candidate.github_url" target="_blank" rel="noopener noreferrer"
             class="text-[#c8ff00] hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
            GitHub
          </a>
          <a v-if="app.candidate.portfolio_url" :href="app.candidate.portfolio_url" target="_blank" rel="noopener noreferrer"
             class="text-[#c8ff00] hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
            Portfolio
          </a>
        </div>
      </div>

      <!-- Cover letter -->
      <div v-if="app.cover_letter" class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 mb-6">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-3">Cover Letter</h2>
        <p class="text-gray-300 whitespace-pre-wrap">{{ app.cover_letter }}</p>
      </div>

      <!-- Answers with scoring -->
      <div v-if="app.answers?.length" class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 mb-6">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-4">Screening Answers</h2>
        <div class="space-y-5">
          <div
            v-for="a in app.answers"
            :key="a.id"
            class="border border-[#1e1e1e] rounded-lg p-4"
            :class="a.is_correct === true ? 'border-[#c8ff00]/30' : a.is_correct === false ? 'border-red-500/20' : ''"
          >
            <p class="text-gray-400 text-sm mb-1">{{ a.question?.question }}</p>
            <div class="flex items-center justify-between">
              <p class="text-white">{{ a.answer }}</p>
              <span v-if="a.is_correct !== null" class="text-xs px-2 py-0.5 rounded-full" :class="a.is_correct ? 'bg-[#c8ff00]/10 text-[#c8ff00]' : 'bg-red-500/10 text-red-400'">
                {{ a.is_correct ? '✓ Correct' : '✗ Incorrect' }}
              </span>
            </div>
            <p v-if="a.question?.correct_answer" class="text-xs text-gray-500 mt-1">
              Expected: {{ a.question.correct_answer }}
            </p>
            <!-- AI open-text feedback -->
            <div v-if="a.ai_feedback" class="mt-3 bg-[#0f0f0f] rounded-lg px-3 py-2 flex items-start justify-between gap-3">
              <p class="text-xs text-gray-400 leading-relaxed">{{ a.ai_feedback }}</p>
              <span class="text-xs font-semibold whitespace-nowrap" :class="a.ai_score >= 7 ? 'text-[#c8ff00]' : a.ai_score >= 4 ? 'text-yellow-400' : 'text-red-400'">
                {{ a.ai_score }}/10
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Interview CTA -->
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-4">Interview</h2>
        <div v-if="app.interview_room" class="flex items-center gap-4 flex-wrap">
          <p class="text-gray-300 text-sm">Scheduled for {{ formatDate(app.interview_room.scheduled_at) }}</p>
          <router-link
            :to="{ name: 'manager.interview.room', params: { roomId: app.interview_room.id } }"
            class="px-4 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg text-sm hover:bg-[#b8ef00] transition-colors"
          >Join Room</router-link>
        </div>
        <div v-else class="flex gap-3 flex-wrap">
          <button
            class="px-4 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg text-sm hover:bg-[#b8ef00] transition-colors"
            @click="scheduleModal = true"
          >Schedule Interview</button>
          <button
            class="px-4 py-2 border border-[#1e1e1e] text-gray-300 rounded-lg text-sm hover:border-[#c8ff00] transition-colors"
            @click="startInstant"
          >Start Instant Interview</button>
        </div>
        <p v-if="interviewError" class="mt-3 text-red-400 text-sm">{{ interviewError }}</p>

        <!-- AI Interview Questions -->
        <div class="mt-6 pt-5 border-t border-[#1e1e1e]">
          <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">AI Interview Questions</p>
            <button
              class="px-3 py-1.5 border border-[#c8ff00]/40 text-[#c8ff00] rounded-lg text-xs font-semibold hover:bg-[#c8ff00]/10 transition-colors disabled:opacity-40"
              :disabled="generatingQuestions"
              @click="generateInterviewQuestions"
            >{{ generatingQuestions ? 'Generating…' : 'Generate Questions' }}</button>
          </div>
          <p v-if="questionsError" class="text-red-400 text-xs mb-2">{{ questionsError }}</p>
          <ol v-if="interviewQuestions.length" class="space-y-2 list-decimal list-inside">
            <li
              v-for="(q, i) in interviewQuestions"
              :key="i"
              class="text-sm text-gray-300 leading-relaxed"
            >{{ q }}</li>
          </ol>
          <p v-else-if="!generatingQuestions" class="text-gray-600 text-xs">Click "Generate Questions" to get AI-tailored interview questions for this candidate.</p>
        </div>
      </div>
    </template>
  </div>

  <!-- Schedule Modal -->
  <div v-if="scheduleModal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
    <div class="bg-[#141414] border border-[#1e1e1e] rounded-2xl p-6 w-full max-w-md">
      <h2 class="text-lg font-bold text-white mb-4">Schedule Interview</h2>
      <div class="space-y-4">
        <div>
          <label class="text-sm text-gray-400 block mb-1">Date &amp; Time</label>
          <input v-model="scheduleForm.scheduled_at" type="datetime-local" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#c8ff00]" />
        </div>
        <div>
          <label class="text-sm text-gray-400 block mb-1">Notes (optional)</label>
          <textarea v-model="scheduleForm.notes" rows="2" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#c8ff00] resize-none" />
        </div>
      </div>
      <div class="flex gap-3 mt-6">
        <button class="flex-1 py-2 border border-[#1e1e1e] rounded-lg text-gray-300" @click="scheduleModal = false">Cancel</button>
        <button
          class="flex-1 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg disabled:opacity-50"
          :disabled="scheduling"
          @click="scheduleInterview"
        >{{ scheduling ? 'Scheduling…' : 'Confirm' }}</button>
      </div>
      <p v-if="scheduleError" class="mt-3 text-red-400 text-sm">{{ scheduleError }}</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import api from '@/lib/api';
import AiScoreCard from '@/components/AiScoreCard.vue';

const route = useRoute();
const app = ref<any>(null);
const loading = ref(true);
const selectedStatus = ref('');
const interviewError = ref('');

// Schedule modal
const scheduleModal = ref(false);
const scheduling = ref(false);
const scheduleError = ref('');
const scheduleForm = reactive({ scheduled_at: '', notes: '' });

// AI interview questions
const interviewQuestions = ref<string[]>([]);
const generatingQuestions = ref(false);
const questionsError = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get(`/manager/applications/${route.params.id}`);
        app.value = data.data ?? data;
        selectedStatus.value = app.value?.status ?? 'pending';
        // Pre-populate questions if already generated
        if (app.value?.interview_room?.ai_suggested_questions?.length) {
            interviewQuestions.value = app.value.interview_room.ai_suggested_questions;
        }
    } finally {
        loading.value = false;
    }
});

async function updateStatus() {
    try {
        await api.put(`/manager/applications/${route.params.id}/status`, { status: selectedStatus.value });
        if (app.value) app.value.status = selectedStatus.value;
    } catch {
        if (app.value) selectedStatus.value = app.value.status;
    }
}

async function generateInterviewQuestions() {
    generatingQuestions.value = true;
    questionsError.value = '';
    try {
        const { data } = await api.post(`/manager/applications/${route.params.id}/interview-questions`);
        interviewQuestions.value = data.questions ?? [];
    } catch (e: any) {
        questionsError.value = e.response?.data?.message ?? 'Failed to generate questions.';
    } finally {
        generatingQuestions.value = false;
    }
}

async function scheduleInterview() {
    scheduling.value = true;
    scheduleError.value = '';
    try {
        const { data } = await api.post('/manager/interviews/schedule', {
            application_id: app.value.id,
            scheduled_at: scheduleForm.scheduled_at,
            notes: scheduleForm.notes,
        });
        app.value.interview_room = data;
        scheduleModal.value = false;
    } catch (e: any) {
        scheduleError.value = e.response?.data?.message ?? 'Failed to schedule.';
    } finally {
        scheduling.value = false;
    }
}

async function startInstant() {
    interviewError.value = '';
    try {
        const { data } = await api.post('/manager/interviews/instant', { application_id: app.value.id });
        app.value.interview_room = data;
    } catch (e: any) {
        interviewError.value = e.response?.data?.message ?? 'Failed to start interview.';
    }
}

function formatDate(iso: string | null) {
    if (!iso) return 'TBD';
    return new Date(iso).toLocaleString();
}
</script>
