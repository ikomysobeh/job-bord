<template>
    <div style="padding:48px 24px;">
        <div style="max-width:900px; margin:0 auto;">
            <h1 style="font-size:32px; font-weight:800; margin:0 0 8px;">Candidate Dashboard</h1>
            <p style="color:#555; margin:0 0 40px;">Welcome back, {{ auth.user?.name }}</p>

            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:16px; margin-bottom:40px;">
                <div class="stat-card">
                    <p class="stat-label">Total Applications</p>
                    <p class="stat-value">{{ stats.total }}</p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Shortlisted</p>
                    <p class="stat-value">{{ stats.shortlisted }}</p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Interviews</p>
                    <p class="stat-value" style="color:#c8ff00;">{{ stats.interviews }}</p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Hired</p>
                    <p class="stat-value" style="color:#c8ff00;">{{ stats.hired }}</p>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-bottom:32px;">
                <router-link to="/jobs" class="btn-action">Browse Jobs →</router-link>
                <router-link to="/candidate/profile" class="btn-action-outline">Update Profile</router-link>
                <router-link to="/candidate/applications" class="btn-action-outline">My Applications</router-link>
            </div>

            <!-- Recent applications -->
            <div style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:24px; margin-bottom:24px;">
                <h3 style="font-size:14px; font-weight:700; margin:0 0 20px; text-transform:uppercase; letter-spacing:1px; color:#c8ff00;">Recent Applications</h3>
                <div v-if="loading" style="color:#555; text-align:center; padding:32px;">Loading...</div>
                <div v-else-if="applications.length === 0" style="color:#444; text-align:center; padding:32px; font-size:14px;">No applications yet. <router-link to="/jobs" style="color:#c8ff00; text-decoration:none;">Browse jobs →</router-link></div>
                <div v-else style="display:flex; flex-direction:column; gap:12px;">
                    <div v-for="app in applications" :key="app.id" @click="$router.push(`/candidate/applications/${app.id}`)" style="display:flex; justify-content:space-between; align-items:center; padding:14px 16px; background:#1a1a1a; border-radius:10px; cursor:pointer;">
                        <div>
                            <p style="font-size:14px; font-weight:600; margin:0 0 4px;">{{ app.job?.title }}</p>
                            <p style="font-size:12px; color:#555; margin:0;">{{ app.job?.company?.name }}</p>
                        </div>
                        <span :class="statusBadge(app.status)" class="status-pill">{{ statusLabel(app.status) }}</span>
                    </div>
                </div>
            </div>

            <!-- Scheduled Interviews -->
            <div v-if="interviews.length" style="background:#141414; border:1px solid rgba(200,255,0,0.2); border-radius:16px; padding:24px;">
                <h3 style="font-size:14px; font-weight:700; margin:0 0 20px; text-transform:uppercase; letter-spacing:1px; color:#c8ff00;">Upcoming Interviews</h3>
                <div style="display:flex; flex-direction:column; gap:12px;">
                    <div v-for="room in interviews" :key="room.id" style="display:flex; justify-content:space-between; align-items:center; padding:16px; background:#1a2a1a; border-radius:12px; border:1px solid rgba(200,255,0,0.15);">
                        <div>
                            <p style="font-size:14px; font-weight:600; margin:0 0 4px;">{{ room.application?.job?.title ?? 'Interview' }}</p>
                            <p style="font-size:12px; color:#888; margin:0;">
                                {{ room.type === 'instant' ? 'Instant interview' : formatDate(room.scheduled_at) }}
                            </p>
                        </div>
                        <router-link
                            :to="`/candidate/interviews/${room.id}`"
                            style="background:#c8ff00; color:#0f0f0f; font-size:13px; font-weight:700; padding:8px 20px; border-radius:8px; text-decoration:none;"
                        >Join →</router-link>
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
const interviews = ref<any[]>([]);

import { statusPill, statusLabel } from '@/lib/applicationStatus';

const stats = computed(() => ({
    total: applications.value.length,
    shortlisted: applications.value.filter(a => a.status === 'shortlisted').length,
    interviews: interviews.value.length,
    hired: applications.value.filter(a => a.status === 'hired').length,
}));

const statusBadge = (status: string) => statusPill(status);

function formatDate(iso: string | null) {
    if (!iso) return 'TBD';
    return new Date(iso).toLocaleString();
}

onMounted(async () => {
    try {
        const { data } = await api.get('/candidate/applications');
        const apps = data.data ?? data;
        applications.value = apps;
        interviews.value = apps
            .filter((a: any) =>
                a.interview_room &&
                a.interview_room.status !== 'ended' &&
                a.candidate_id === auth.user?.id
            )
            .map((a: any) => ({ ...a.interview_room, application: a }));
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.stat-card { background:#141414; border:1px solid #1e1e1e; border-radius:14px; padding:24px; }
.stat-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:1px; color:#555; margin:0 0 8px; }
.stat-value { font-size:36px; font-weight:800; margin:0; color:#fff; }
.btn-action { background:#c8ff00; color:#0f0f0f; font-size:13px; font-weight:700; padding:12px 24px; border-radius:9999px; text-decoration:none; }
.btn-action-outline { background:transparent; border:1px solid #2a2a2a; color:#fff; font-size:13px; font-weight:600; padding:12px 24px; border-radius:9999px; text-decoration:none; }
.status-pill { font-size:11px; font-weight:600; letter-spacing:0.5px; padding:4px 12px; border-radius:9999px; text-transform:capitalize; }
.pill-gray { background:#222; color:#888; }
.pill-blue { background:rgba(59,130,246,0.15); color:#60a5fa; }
.pill-lime { background:rgba(200,255,0,0.1); color:#c8ff00; }
.pill-green { background:rgba(34,197,94,0.1); color:#4ade80; }
.pill-red { background:rgba(239,68,68,0.1); color:#f87171; }
</style>
