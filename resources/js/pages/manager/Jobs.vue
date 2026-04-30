<template>
    <div style="padding:48px 24px;">
        <div style="max-width:1000px; margin:0 auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
                <h1 style="font-size:28px; font-weight:800; margin:0;">Job Listings</h1>
                <router-link to="/manager/jobs/create" style="background:#c8ff00; color:#0f0f0f; font-size:13px; font-weight:700; padding:10px 22px; border-radius:9999px; text-decoration:none;">+ New Job</router-link>
            </div>
            <div v-if="loading" style="color:#555; text-align:center; padding:48px;">Loading...</div>
            <div v-else style="display:flex; flex-direction:column; gap:12px;">
                <div v-for="job in jobs" :key="job.id" style="background:#141414; border:1px solid #1e1e1e; border-radius:14px; padding:20px 24px; display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
                    <div>
                        <h3 style="font-size:15px; font-weight:600; margin:0 0 6px;">{{ job.title }}</h3>
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <span style="font-size:11px; padding:3px 10px; border-radius:9999px; background:#1e1e1e; color:#888;">{{ job.type }}</span>
                            <span style="font-size:11px; padding:3px 10px; border-radius:9999px; background:#1e1e1e; color:#888;">{{ job.location }}</span>
                            <span style="font-size:11px; padding:3px 10px; border-radius:9999px;" :style="job.status === 'published' ? 'background:rgba(200,255,0,0.1); color:#c8ff00;' : 'background:#1e1e1e; color:#555;'">{{ job.status }}</span>
                        </div>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center;">
                        <span style="font-size:12px; color:#555;">{{ job.applications_count ?? 0 }} applications</span>
                        <router-link :to="`/manager/jobs/${job.id}/edit`" style="font-size:12px; color:#888; text-decoration:none; padding:6px 14px; border:1px solid #2a2a2a; border-radius:8px;">Edit</router-link>
                        <button @click="toggleStatus(job)" style="font-size:12px; color:#c8ff00; background:rgba(200,255,0,0.08); border:1px solid rgba(200,255,0,0.2); padding:6px 14px; border-radius:8px; cursor:pointer;">
                            {{ job.status === 'published' ? 'Close' : 'Publish' }}
                        </button>
                    </div>
                </div>
                <div v-if="jobs.length === 0" style="color:#444; text-align:center; padding:48px; font-size:14px;">No jobs yet. <router-link to="/manager/jobs/create" style="color:#c8ff00; text-decoration:none;">Create your first →</router-link></div>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
import { ref, onMounted } from 'vue';
import api from '@/lib/api';
const loading = ref(true);
const jobs = ref<any[]>([]);
async function loadJobs() {
    loading.value = true;
    try { const { data } = await api.get('/manager/jobs'); jobs.value = data.data ?? data; }
    finally { loading.value = false; }
}
async function toggleStatus(job: any) {
    try {
        if (job.status === 'published') {
            await api.post(`/manager/jobs/${job.id}/close`);
            job.status = 'closed';
        } else {
            await api.post(`/manager/jobs/${job.id}/publish`);
            job.status = 'published';
        }
    } catch (e: any) {
        const msg = e.response?.data?.message ?? 'Action failed.';
        alert(msg);
    }
}
onMounted(loadJobs);
</script>
