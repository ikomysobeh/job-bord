<template>
    <div style="padding:48px 24px;">
        <div style="max-width:640px; margin:0 auto;">
            <h1 style="font-size:28px; font-weight:800; margin:0 0 8px;">My Profile</h1>
            <p style="color:#555; font-size:14px; margin:0 0 36px;">Keep your profile updated to improve your match score.</p>
            <form @submit.prevent="handleSave" style="background:#141414; border:1px solid #1e1e1e; border-radius:20px; padding:32px; display:flex; flex-direction:column; gap:20px;">
                <div v-if="success" style="background:rgba(200,255,0,0.08); border:1px solid rgba(200,255,0,0.2); color:#c8ff00; font-size:13px; padding:12px 16px; border-radius:10px;">Profile updated!</div>
                <div v-if="saveError" style="background:rgba(255,80,80,0.08); border:1px solid rgba(255,80,80,0.2); color:#ff5050; font-size:13px; padding:12px 16px; border-radius:10px;">{{ saveError }}</div>
                <div>
                    <label class="field-label">Headline / Title</label>
                    <input v-model="form.title" type="text" placeholder="e.g. Senior Vue.js Developer" class="field" />
                </div>
                <div>
                    <label class="field-label">Bio</label>
                    <textarea v-model="form.bio" rows="4" placeholder="Tell employers about yourself..." class="field" style="resize:vertical;"></textarea>
                </div>
                <div>
                    <label class="field-label">Skills (comma separated)</label>
                    <input v-model="skillsInput" type="text" placeholder="Vue.js, TypeScript, Laravel..." class="field" />
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div>
                        <label class="field-label">Location</label>
                        <input v-model="form.location" type="text" placeholder="City, Country" class="field" />
                    </div>
                    <div>
                        <label class="field-label">Experience Level</label>
                        <select v-model="form.experience_level" class="field" style="cursor:pointer;">
                            <option value="">Select level</option>
                            <option value="junior">Junior</option>
                            <option value="mid">Mid-Level</option>
                            <option value="senior">Senior</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="field-label">Expected Salary (USD/yr)</label>
                    <input v-model.number="form.expected_salary" type="number" placeholder="80000" class="field" />
                </div>
                <div>
                    <label class="field-label">LinkedIn URL</label>
                    <input v-model="form.linkedin_url" type="url" placeholder="https://linkedin.com/in/..." class="field" />
                </div>
                <div>
                    <label class="field-label">GitHub URL</label>
                    <input v-model="form.github_url" type="url" placeholder="https://github.com/..." class="field" />
                </div>
                <div>
                    <label class="field-label">Portfolio URL</label>
                    <input v-model="form.portfolio_url" type="url" placeholder="https://yoursite.com" class="field" />
                </div>
                <button type="submit" :disabled="loading" style="background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px; border-radius:10px; border:none; cursor:pointer;">
                    {{ loading ? 'Saving...' : 'Save Profile' }}
                </button>
            </form>

                <!-- Resume Upload -->
            <div style="background:#141414; border:1px solid #1e1e1e; border-radius:20px; padding:32px; margin-top:24px;">
                <h3 style="font-size:16px; font-weight:700; margin:0 0 16px;">Resume / CV</h3>
                <div v-if="resumeUrl" style="margin-bottom:16px; display:flex; align-items:center; gap:12px;">
                    <a :href="resumeUrl" target="_blank" style="font-size:14px; color:#c8ff00; text-decoration:none;">📄 View Current Resume →</a>
                </div>
                <div v-if="resumeSuccess" style="background:rgba(200,255,0,0.08); border:1px solid rgba(200,255,0,0.2); color:#c8ff00; font-size:13px; padding:10px 14px; border-radius:10px; margin-bottom:12px;">Resume uploaded!</div>
                <div v-if="resumeError" style="background:rgba(255,80,80,0.08); border:1px solid rgba(255,80,80,0.2); color:#ff5050; font-size:13px; padding:10px 14px; border-radius:10px; margin-bottom:12px;">{{ resumeError }}</div>

                <div style="display:flex; flex-direction:column; gap:12px;">
                    <!-- Styled file picker -->
                    <label style="display:flex; align-items:center; gap:12px; cursor:pointer;">
                        <span style="background:#0f0f0f; border:1px solid #2a2a2a; color:#aaa; font-size:13px; padding:10px 16px; border-radius:8px; white-space:nowrap;">Choose PDF…</span>
                        <span style="font-size:13px; color:#666; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ resumeFileName || 'No file selected' }}
                        </span>
                        <input ref="fileInput" type="file" accept=".pdf" @change="onFileChange" style="display:none;" />
                    </label>

                    <button
                        @click="uploadResume"
                        :disabled="!resumeFile || resumeUploading"
                        type="button"
                        style="align-self:flex-start; background:#c8ff00; color:#0f0f0f; font-size:13px; font-weight:700; padding:10px 24px; border-radius:8px; border:none; cursor:pointer; opacity:1;"
                        :style="{ opacity: (!resumeFile || resumeUploading) ? '0.4' : '1', cursor: (!resumeFile || resumeUploading) ? 'not-allowed' : 'pointer' }"
                    >
                        {{ resumeUploading ? 'Uploading…' : 'Upload Resume' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
import { ref, onMounted } from 'vue';
import api from '@/lib/api';

const loading = ref(false);
const success = ref(false);
const saveError = ref('');

// Separate skills as a string for the input, send as array to API
const skillsInput = ref('');

const form = ref({
    title: '',
    bio: '',
    location: '',
    experience_level: '',
    expected_salary: null as number | null,
    linkedin_url: '',
    github_url: '',
    portfolio_url: '',
});

const resumeUrl = ref<string | null>(null);
const resumeFile = ref<File | null>(null);
const resumeFileName = ref('');
const resumeUploading = ref(false);
const resumeSuccess = ref(false);
const resumeError = ref('');
const fileInput = ref<HTMLInputElement | null>(null);

function onFileChange(e: Event) {
    const target = e.target as HTMLInputElement;
    resumeFile.value = target.files?.[0] ?? null;
    resumeFileName.value = resumeFile.value?.name ?? '';
}

async function uploadResume() {
    if (!resumeFile.value) return;
    resumeUploading.value = true;
    resumeSuccess.value = false;
    resumeError.value = '';
    try {
        const fd = new FormData();
        fd.append('resume', resumeFile.value);
        const { data } = await api.post('/candidate/resume', fd, { headers: { 'Content-Type': 'multipart/form-data' } });
        resumeUrl.value = data.resume_url ?? data.data?.resume_url ?? null;
        resumeSuccess.value = true;
        // Reset the file input after successful upload
        resumeFile.value = null;
        resumeFileName.value = '';
        if (fileInput.value) fileInput.value.value = '';
    } catch (e: any) {
        resumeError.value = e.response?.data?.message ?? 'Upload failed.';
    } finally {
        resumeUploading.value = false;
    }
}

async function handleSave() {
    loading.value = true;
    success.value = false;
    saveError.value = '';
    try {
        const payload = {
            ...form.value,
            // Convert comma-separated string → array for backend
            skills: skillsInput.value
                ? skillsInput.value.split(',').map((s) => s.trim()).filter(Boolean)
                : [],
        };
        await api.put('/candidate/profile', payload);
        success.value = true;
    } catch (e: any) {
        saveError.value = e.response?.data?.message ?? 'Save failed. Please check the form and try again.';
    } finally {
        loading.value = false;
    }
}

onMounted(async () => {
    try {
        const { data } = await api.get('/candidate/profile');
        const profile = data.data ?? data;
        form.value.title           = profile.title ?? '';
        form.value.bio             = profile.bio ?? '';
        form.value.location        = profile.location ?? '';
        form.value.experience_level = profile.experience_level ?? '';
        form.value.expected_salary  = profile.expected_salary ?? null;
        form.value.linkedin_url    = profile.linkedin_url ?? '';
        form.value.github_url      = profile.github_url ?? '';
        form.value.portfolio_url   = profile.portfolio_url ?? '';
        // Convert array → comma string for the input field
        skillsInput.value = Array.isArray(profile.skills)
            ? profile.skills.join(', ')
            : (profile.skills ?? '');
        resumeUrl.value = profile.resume_url ?? null;
    } catch {
        // Profile may not exist yet for new users — that is OK
    }
});
</script>
<style scoped>
.field-label { display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px; }
.field { width:100%; background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:14px; padding:12px 16px; border-radius:10px; outline:none; box-sizing:border-box; }
.field:focus { border-color:#c8ff00; }
</style>
