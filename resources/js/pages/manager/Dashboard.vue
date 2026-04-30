<template>
    <div style="padding:48px 24px;">
        <div style="max-width:1100px; margin:0 auto;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:40px; flex-wrap:wrap; gap:16px;">
                <div>
                    <h1 style="font-size:32px; font-weight:800; margin:0 0 8px;">Manager Dashboard</h1>
                    <p style="color:#555; margin:0;">{{ auth.user?.company?.name }}</p>
                </div>
                <router-link to="/manager/jobs/create" style="background:#c8ff00; color:#0f0f0f; font-size:14px; font-weight:700; padding:12px 24px; border-radius:9999px; text-decoration:none;">+ Post a Job</router-link>
            </div>

            <!-- Stats -->
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:16px; margin-bottom:40px;">
                <div class="stat-card">
                    <p class="stat-label">Active Jobs</p>
                    <p class="stat-value" style="color:#c8ff00;">{{ stats.activeJobs }}</p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Total Applications</p>
                    <p class="stat-value">{{ stats.totalApplications }}</p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Pending Review</p>
                    <p class="stat-value">{{ stats.pending }}</p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Interviews Scheduled</p>
                    <p class="stat-value" style="color:#c8ff00;">{{ stats.interviews }}</p>
                </div>
            </div>

            <!-- Quick Links -->
            <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:40px;">
                <router-link to="/manager/jobs" class="link-card">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    Manage Jobs
                </router-link>
                <router-link to="/manager/applications" class="link-card">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Applications
                </router-link>
                <router-link to="/manager/company" class="link-card">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    Company Settings
                </router-link>
            </div>

            <!-- Recent Applications -->
            <div style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:24px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <h3 style="font-size:14px; font-weight:700; margin:0; text-transform:uppercase; letter-spacing:1px; color:#c8ff00;">Recent Applications</h3>
                    <router-link to="/manager/applications" style="font-size:13px; color:#666; text-decoration:none;">View all →</router-link>
                </div>
                <div v-if="loading" style="color:#555; text-align:center; padding:32px;">Loading...</div>
                <div v-else-if="applications.length === 0" style="color:#444; text-align:center; padding:32px; font-size:14px;">No applications yet. <router-link to="/manager/jobs/create" style="color:#c8ff00; text-decoration:none;">Post a job →</router-link></div>
                <div v-else style="display:flex; flex-direction:column; gap:10px;">
                    <div v-for="app in applications.slice(0,8)" :key="app.id" @click="$router.push(`/manager/applications/${app.id}`)" style="display:flex; align-items:center; justify-content:space-between; padding:14px 16px; background:#1a1a1a; border-radius:10px; cursor:pointer; transition:background 0.2s;" @mouseenter="e => (e.currentTarget as HTMLElement).style.background='#222'" @mouseleave="e => (e.currentTarget as HTMLElement).style.background='#1a1a1a'">
                        <div>
                            <p style="font-size:14px; font-weight:600; margin:0 0 3px;">{{ app.candidate?.name }}</p>
                            <p style="font-size:12px; color:#555; margin:0;">{{ app.job?.title }}</p>
                        </div>
                        <div style="display:flex; align-items:center; gap:12px;">
                            <span v-if="app.match_score !== undefined" style="font-size:13px; font-weight:600; color:#c8ff00;">{{ app.match_score }}%</span>
                            <span class="status-pill" :class="statusClass(app.status)">{{ app.status }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useAuthStore } from '@/stores/auth';
import api from '@/lib/api';

const auth = useAuthStore();
const loading = ref(true);
const applications = ref<any[]>([]);
const jobs = ref<any[]>([]);

const stats = computed(() => ({
    activeJobs: jobs.value.filter((j: any) => j.status === 'published').length,
    totalApplications: applications.value.length,
    pending: applications.value.filter((a: any) => a.status === 'pending').length,
    interviews: applications.value.filter((a: any) => a.status === 'interview').length,
}));

function statusClass(status: string) {
    const map: Record<string, string> = { pending: 'pill-gray', reviewing: 'pill-blue', interview: 'pill-lime', offered: 'pill-green', rejected: 'pill-red' };
    return map[status] ?? 'pill-gray';
}

onMounted(async () => {
    try {
        const [appsRes, jobsRes] = await Promise.all([api.get('/manager/applications'), api.get('/manager/jobs')]);
        applications.value = appsRes.data.data ?? appsRes.data;
        jobs.value = jobsRes.data.data ?? jobsRes.data;
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.stat-card { background:#141414; border:1px solid #1e1e1e; border-radius:14px; padding:24px; }
.stat-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:1px; color:#555; margin:0 0 8px; }
.stat-value { font-size:36px; font-weight:800; margin:0; }
.link-card { display:inline-flex; align-items:center; gap:10px; background:#141414; border:1px solid #1e1e1e; color:#fff; font-size:14px; font-weight:600; padding:14px 22px; border-radius:12px; text-decoration:none; transition:border-color 0.2s; }
.link-card:hover { border-color:#2a2a2a; }
.status-pill { font-size:11px; font-weight:600; letter-spacing:0.5px; padding:4px 12px; border-radius:9999px; text-transform:capitalize; }
.pill-gray { background:#222; color:#888; }
.pill-blue { background:rgba(59,130,246,0.15); color:#60a5fa; }
.pill-lime { background:rgba(200,255,0,0.1); color:#c8ff00; }
.pill-green { background:rgba(34,197,94,0.1); color:#4ade80; }
.pill-red { background:rgba(239,68,68,0.1); color:#f87171; }
</style>
