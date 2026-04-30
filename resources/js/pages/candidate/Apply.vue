<template>
  <div class="max-w-2xl mx-auto px-4 py-12">
    <div class="mb-6">
      <router-link :to="{ name: 'job.show', params: { id: jobId } }" class="text-gray-400 hover:text-[#c8ff00] text-sm flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to job
      </router-link>
    </div>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <template v-else-if="job">
      <h1 class="text-2xl font-bold text-white mb-1">Apply for {{ job.title }}</h1>
      <p class="text-gray-400 mb-8">{{ job.company?.name }}</p>

      <!-- Step indicator -->
      <div class="flex items-center gap-2 mb-8">
        <div
          v-for="(step, i) in steps"
          :key="i"
          class="flex items-center gap-2"
        >
          <div
            class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold"
            :class="currentStep >= i ? 'bg-[#c8ff00] text-black' : 'bg-[#1e1e1e] text-gray-400'"
          >{{ i + 1 }}</div>
          <span class="text-xs text-gray-400 hidden sm:block">{{ step }}</span>
          <div v-if="i < steps.length - 1" class="w-6 h-px bg-[#1e1e1e]" />
        </div>
      </div>

      <!-- Step 0: Cover Letter -->
      <div v-if="currentStep === 0" class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Cover Letter</h2>
        <textarea
          v-model="form.cover_letter"
          rows="6"
          placeholder="Tell the employer why you're a great fit…"
          class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#c8ff00] resize-none"
        />
      </div>

      <!-- Step 1: Screening Questions (only if job has questions) -->
      <div v-else-if="isQuestionStep" class="space-y-6">
        <div
          v-for="(q, idx) in job.screening_questions"
          :key="q.id"
          class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6"
        >
          <p class="text-white font-medium mb-3">{{ idx + 1 }}. {{ q.question }}</p>

          <!-- Multiple choice -->
          <div v-if="q.type === 'multiple_choice'" class="space-y-2">
            <label
              v-for="opt in q.options"
              :key="opt"
              class="flex items-center gap-3 cursor-pointer"
            >
              <input
                type="radio"
                :name="`q_${q.id}`"
                :value="opt"
                v-model="form.answers[q.id]"
                class="accent-[#c8ff00]"
              />
              <span class="text-gray-300">{{ opt }}</span>
            </label>
          </div>

          <!-- Yes/No -->
          <div v-else-if="q.type === 'yes_no'" class="flex gap-4">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="radio" :name="`q_${q.id}`" value="yes" v-model="form.answers[q.id]" class="accent-[#c8ff00]" />
              <span class="text-gray-300">Yes</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="radio" :name="`q_${q.id}`" value="no" v-model="form.answers[q.id]" class="accent-[#c8ff00]" />
              <span class="text-gray-300">No</span>
            </label>
          </div>

          <!-- Text -->
          <input
            v-else
            type="text"
            v-model="form.answers[q.id]"
            placeholder="Your answer…"
            class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-[#c8ff00]"
          />
        </div>
      </div>

      <!-- Review & Submit (last step) -->
      <div v-else class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 text-center">
        <div class="w-16 h-16 rounded-full bg-[#c8ff00]/10 flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-[#c8ff00]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <h2 class="text-lg font-semibold text-white mb-2">Ready to submit?</h2>
        <p class="text-gray-400 text-sm mb-6">Review your application before sending.</p>
        <div class="text-left space-y-2 mb-6">
          <div class="flex justify-between text-sm">
            <span class="text-gray-400">Cover letter</span>
            <span class="text-white">{{ form.cover_letter ? 'Included' : 'Not provided' }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-400">Questions answered</span>
            <span class="text-white">{{ Object.keys(form.answers).length }} / {{ job.screening_questions?.length ?? 0 }}</span>
          </div>
        </div>
      </div>

      <!-- Navigation -->
      <div class="flex justify-between mt-6">
        <button
          v-if="currentStep > 0"
          class="px-5 py-2 border border-[#1e1e1e] text-gray-300 rounded-lg hover:border-[#c8ff00] transition-colors"
          @click="currentStep--"
        >
          Back
        </button>
        <div v-else />

        <button
          v-if="!isReviewStep"
          class="px-5 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg hover:bg-[#b8ef00] transition-colors"
          @click="currentStep++"
        >
          Continue
        </button>

        <button
          v-else
          class="px-6 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg hover:bg-[#b8ef00] transition-colors disabled:opacity-50"
          :disabled="submitting"
          @click="submit"
        >
          {{ submitting ? 'Submitting…' : 'Submit Application' }}
        </button>
      </div>

      <p v-if="errorMsg" class="mt-4 text-red-400 text-sm text-center">{{ errorMsg }}</p>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/lib/api';

const route = useRoute();
const router = useRouter();
const jobId = route.params.id as string;

const job = ref<any>(null);
const loading = ref(true);
const submitting = ref(false);
const errorMsg = ref('');
const currentStep = ref(0);

const hasQuestions = computed(() => (job.value?.screening_questions?.length ?? 0) > 0);
const steps = computed(() =>
    hasQuestions.value ? ['Cover Letter', 'Questions', 'Review'] : ['Cover Letter', 'Review']
);

// Map logical step to component slot: 0=cover letter, 1=questions (if any), last=review
const isQuestionStep = computed(() => hasQuestions.value && currentStep.value === 1);
const isReviewStep = computed(() => currentStep.value === steps.value.length - 1);

const form = reactive<{ cover_letter: string; answers: Record<number, string> }>({
    cover_letter: '',
    answers: {},
});

onMounted(async () => {
    try {
        const { data } = await api.get(`/jobs/${jobId}`);
        job.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

async function submit() {
    submitting.value = true;
    errorMsg.value = '';
    try {
        const answers = Object.entries(form.answers).map(([questionId, answer]) => ({
            question_id: Number(questionId),
            answer,
        }));
        await api.post('/candidate/applications', { job_id: jobId, cover_letter: form.cover_letter, answers });
        router.push({ name: 'candidate.applications' });
    } catch (e: any) {
        errorMsg.value = e.response?.data?.message ?? 'Submission failed.';
    } finally {
        submitting.value = false;
    }
}
</script>
