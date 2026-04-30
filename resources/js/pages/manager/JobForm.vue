<template>
    <div style="padding:48px 24px;">
        <div style="max-width:680px; margin:0 auto;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:36px;">
                <router-link to="/manager/jobs" style="color:#555; text-decoration:none; font-size:22px;">←</router-link>
                <h1 style="font-size:28px; font-weight:800; margin:0;">{{ isEdit ? 'Edit Job' : 'Post a Job' }}</h1>
            </div>
            <form @submit.prevent="handleSubmit" style="background:#141414; border:1px solid #1e1e1e; border-radius:20px; padding:32px; display:flex; flex-direction:column; gap:20px;">
                <div v-if="error" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); color:#f87171; font-size:13px; padding:12px 16px; border-radius:10px;">{{ error }}</div>
                <div>
                    <label class="field-label">Job Title *</label>
                    <input v-model="form.title" required type="text" placeholder="e.g. Senior Vue.js Developer" class="field" />
                </div>
                <div>
                    <label class="field-label">Description *</label>
                    <textarea v-model="form.description" required rows="6" placeholder="Describe the role, responsibilities, requirements..." class="field" style="resize:vertical;"></textarea>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div>
                        <label class="field-label">Job Type</label>
                        <select v-model="form.type" class="field">
                            <option value="full_time">Full-Time</option>
                            <option value="part_time">Part-Time</option>
                            <option value="contract">Contract</option>
                            <option value="internship">Internship</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label">Location</label>
                        <input v-model="form.location" type="text" placeholder="City, Country or Remote" class="field" />
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div>
                        <label class="field-label">Min Salary (USD/yr)</label>
                        <input v-model.number="form.salary_min" type="number" placeholder="60000" class="field" />
                    </div>
                    <div>
                        <label class="field-label">Max Salary (USD/yr)</label>
                        <input v-model.number="form.salary_max" type="number" placeholder="100000" class="field" />
                    </div>
                </div>
                <div>
                    <label class="field-label">Experience Level</label>
                    <select v-model="form.experience_level" class="field">
                        <option value="">Select level</option>
                        <option value="junior">Junior</option>
                        <option value="mid">Mid-Level</option>
                        <option value="senior">Senior-Level</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">Category *</label>
                    <input v-model="form.category" type="text" placeholder="e.g. Engineering" class="field" />
                </div>
                <div>
                    <label class="field-label">Application Deadline *</label>
                    <input v-model="form.deadline" type="date" class="field" />
                </div>
                <button type="submit" :disabled="loading" style="background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px; border-radius:10px; border:none; cursor:pointer;">
                    <span v-if="loading">Saving...</span>
                    <span v-else>{{ isEdit ? 'Update Job' : 'Post Job' }}</span>
                </button>
            </form>

            <!-- Screening Questions (edit mode only) -->
            <div v-if="isEdit" style="background:#141414; border:1px solid #1e1e1e; border-radius:20px; padding:32px; margin-top:24px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <h3 style="font-size:16px; font-weight:700; margin:0;">Screening Questions</h3>
                    <button @click="addQuestion" type="button" style="background:#c8ff00; color:#0f0f0f; font-size:13px; font-weight:700; padding:8px 18px; border-radius:8px; border:none; cursor:pointer;">+ Add</button>
                </div>
                <div v-if="questionsLoading" style="color:#555; font-size:14px;">Loading…</div>
                <div v-else style="display:flex; flex-direction:column; gap:12px;">
                    <div v-for="q in questions" :key="q.id" style="background:#0f0f0f; border:1px solid #2a2a2a; border-radius:12px; padding:16px;">

                        <!-- Question text -->
                        <input v-model="q.question" @blur="saveQuestion(q)" placeholder="Question text" style="width:100%; background:#141414; border:1px solid #2a2a2a; color:#fff; font-size:13px; padding:8px 12px; border-radius:8px; outline:none; box-sizing:border-box; margin-bottom:10px;" />

                        <!-- Type selector + Points + Delete -->
                        <div style="display:flex; gap:10px; align-items:center; margin-bottom:12px; flex-wrap:wrap;">
                            <select v-model="q.type" @change="onTypeChange(q)" style="flex:1; min-width:130px; background:#141414; border:1px solid #2a2a2a; color:#fff; font-size:12px; padding:6px 10px; border-radius:8px; outline:none;">
                                <option value="open_text">Text (no scoring)</option>
                                <option value="yes_no">Yes / No</option>
                                <option value="multiple_choice">Multiple Choice</option>
                            </select>
                            <div style="display:flex; align-items:center; gap:6px;">
                                <span style="font-size:12px; color:#777; white-space:nowrap;">Points:</span>
                                <input v-model.number="q.weight" type="number" min="1" max="100" @blur="saveQuestion(q)" style="width:62px; background:#141414; border:1px solid #2a2a2a; color:#fff; font-size:13px; padding:6px 8px; border-radius:8px; outline:none; text-align:center;" />
                            </div>
                            <button @click="deleteQuestion(q.id)" type="button" style="color:#555; background:none; border:none; cursor:pointer; font-size:18px; line-height:1; padding:4px;">×</button>
                        </div>

                        <!-- Yes / No correct answer -->
                        <div v-if="q.type === 'yes_no'" style="background:#141414; border:1px solid #1e1e1e; border-radius:8px; padding:10px 14px;">
                            <p style="font-size:12px; color:#777; margin:0 0 8px;">Correct answer:</p>
                            <div style="display:flex; gap:24px;">
                                <label style="display:flex; align-items:center; gap:7px; cursor:pointer; font-size:13px; color:#fff;">
                                    <input type="radio" v-model="q.correct_answer" value="Yes" @change="saveQuestion(q)" style="accent-color:#c8ff00; width:15px; height:15px;" />
                                    Yes
                                </label>
                                <label style="display:flex; align-items:center; gap:7px; cursor:pointer; font-size:13px; color:#fff;">
                                    <input type="radio" v-model="q.correct_answer" value="No" @change="saveQuestion(q)" style="accent-color:#c8ff00; width:15px; height:15px;" />
                                    No
                                </label>
                            </div>
                        </div>

                        <!-- Multiple Choice options -->
                        <div v-if="q.type === 'multiple_choice'" style="background:#141414; border:1px solid #1e1e1e; border-radius:8px; padding:10px 14px;">
                            <p style="font-size:12px; color:#777; margin:0 0 10px;">Options — select radio to mark correct answer:</p>
                            <div style="display:flex; flex-direction:column; gap:8px; margin-bottom:10px;">
                                <div v-for="(opt, idx) in q.options" :key="idx" style="display:flex; align-items:center; gap:8px;">
                                    <input
                                        type="radio"
                                        :name="'q-correct-' + q.id"
                                        :value="idx"
                                        v-model="q.correctAnswerIdx"
                                        @change="saveQuestion(q)"
                                        style="accent-color:#c8ff00; width:15px; height:15px; flex-shrink:0;"
                                    />
                                    <input
                                        v-model="q.options[idx]"
                                        @blur="saveQuestion(q)"
                                        :placeholder="'Option ' + (idx + 1)"
                                        style="flex:1; background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:13px; padding:6px 10px; border-radius:6px; outline:none;"
                                    />
                                    <button @click="removeOption(q, idx)" type="button" style="color:#555; background:none; border:none; cursor:pointer; font-size:16px; padding:2px 6px;">×</button>
                                </div>
                                <p v-if="!q.options.length" style="color:#555; font-size:12px; margin:0;">No options yet. Add at least 2.</p>
                            </div>
                            <button @click="addOption(q)" type="button" style="background:transparent; border:1px solid #2a2a2a; color:#aaa; font-size:12px; padding:5px 14px; border-radius:6px; cursor:pointer;">+ Add option</button>
                        </div>

                    </div>
                    <p v-if="!questions.length" style="color:#555; font-size:14px; margin:0;">No questions yet.</p>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/lib/api';
const route = useRoute(); const router = useRouter();
const isEdit = computed(() => !!route.params.id);
const loading = ref(false); const error = ref('');
const form = ref({ title:'', description:'', type:'full_time', location:'', salary_min:null as number|null, salary_max:null as number|null, experience_level:'junior', category:'', deadline:'' });

// Screening questions
interface Question {
    id: number;
    question: string;
    type: string;
    options: string[];
    correct_answer: string | null;
    correctAnswerIdx: number | null; // local-only: index used for MC radio binding
    weight: number;
}
const questions = ref<Question[]>([]);
const questionsLoading = ref(false);

async function loadQuestions() {
    if (!isEdit.value) return;
    questionsLoading.value = true;
    try {
        const { data } = await api.get(`/manager/jobs/${route.params.id}/questions`);
        const raw = data.data ?? data;
        questions.value = raw.map((q: any) => {
            const opts: string[] = Array.isArray(q.options) ? q.options : [];
            const ca: string | null = q.correct_answer ?? null;
            const caIdx = q.type === 'multiple_choice' && ca !== null ? opts.indexOf(ca) : null;
            return {
                ...q,
                options: opts,
                correct_answer: ca,
                correctAnswerIdx: caIdx !== null && caIdx >= 0 ? caIdx : null,
                weight: q.weight ?? 10,
            };
        });
    } finally {
        questionsLoading.value = false;
    }
}

async function addQuestion() {
    try {
        const { data } = await api.post(`/manager/jobs/${route.params.id}/questions`, {
            question: 'New question',
            type: 'open_text',
            weight: 10,
        });
        const q = data.data ?? data;
        questions.value.push({
            ...q,
            options: Array.isArray(q.options) ? q.options : [],
            correct_answer: q.correct_answer ?? null,
            correctAnswerIdx: null,
            weight: q.weight ?? 10,
        });
    } catch (e: any) {
        alert(e?.response?.data?.message ?? 'Failed to add question.');
    }
}

async function saveQuestion(q: Question) {
    if (!q.question.trim()) return;
    // For MC: derive correct_answer text from the selected index
    const correctAnswer = q.type === 'multiple_choice'
        ? (q.correctAnswerIdx !== null ? (q.options[q.correctAnswerIdx] ?? null) : null)
        : (q.type === 'open_text' ? null : q.correct_answer);
    // Only send options that have text; backend requires min:2 for MC
    const validOptions = q.type === 'multiple_choice' ? q.options.filter(o => o.trim()) : null;
    try {
        await api.put(`/manager/jobs/${route.params.id}/questions/${q.id}`, {
            question: q.question,
            type: q.type,
            options: validOptions,
            correct_answer: correctAnswer,
            weight: q.weight,
        });
    } catch { /* ignore mid-edit validation errors */ }
}

function onTypeChange(q: Question) {
    q.options = [];
    q.correct_answer = null;
    q.correctAnswerIdx = null;
    saveQuestion(q);
}

function addOption(q: Question) {
    q.options.push('');
}

function removeOption(q: Question, idx: number) {
    q.options.splice(idx, 1);
    // Adjust or clear the correct answer index
    if (q.correctAnswerIdx === idx) {
        q.correctAnswerIdx = null;
    } else if (q.correctAnswerIdx !== null && q.correctAnswerIdx > idx) {
        q.correctAnswerIdx--;
    }
    saveQuestion(q);
}

async function deleteQuestion(id: number) {
    await api.delete(`/manager/jobs/${route.params.id}/questions/${id}`);
    questions.value = questions.value.filter(q => q.id !== id);
}
async function handleSubmit() {
    error.value = ''; loading.value = true;
    try {
        if (isEdit.value) {
            await api.put(`/manager/jobs/${route.params.id}`, form.value);
            router.push('/manager/jobs');
        } else {
            const { data } = await api.post('/manager/jobs', form.value);
            const newJob = data.data ?? data;
            // Redirect to edit so manager can add screening questions immediately
            router.push(`/manager/jobs/${newJob.id}/edit`);
        }
    } catch(e:any) { error.value = e?.response?.data?.message ?? 'Error saving job.'; }
    finally { loading.value = false; }
}
onMounted(async () => {
    if (isEdit.value) {
        const { data } = await api.get(`/manager/jobs/${route.params.id}`);
        const job = data.data ?? data;
        form.value.title            = job.title ?? '';
        form.value.description      = job.description ?? '';
        form.value.type             = job.type ?? 'full_time';
        form.value.location         = job.location ?? '';
        form.value.salary_min       = job.salary_min ?? null;
        form.value.salary_max       = job.salary_max ?? null;
        form.value.experience_level = job.experience_level ?? 'junior';
        form.value.category         = job.category ?? '';
        // deadline comes back as YYYY-MM-DD from the resource
        form.value.deadline         = job.deadline ? job.deadline.slice(0, 10) : '';
        loadQuestions();
    }
});
</script>
<style scoped>
.field-label { display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px; }
.field { width:100%; background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:14px; padding:12px 16px; border-radius:10px; outline:none; box-sizing:border-box; }
.field:focus { border-color:#c8ff00; }
</style>
