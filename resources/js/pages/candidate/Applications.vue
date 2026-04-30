<template>
    <div style="padding:48px 24px;">
        <div style="max-width:900px; margin:0 auto;">
            <h1 style="font-size:28px; font-weight:800; margin:0 0 32px;">My Applications</h1>
            <div v-if="loading" style="color:#555; text-align:center; padding:48px;">Loading...</div>
            <div v-else style="display:flex; flex-direction:column; gap:12px;">
                <div v-for="app in applications" :key="app.id" @click="$router.push(`/candidate/applications/${app.id}`)" style="background:#141414; border:1px solid #1e1e1e; border-radius:14px; padding:20px 24px; display:flex; justify-content:space-between; align-items:center; cursor:pointer; gap:16px; flex-wrap:wrap; transition:border-color 0.2s;" @mouseenter="e => (e.currentTarget as HTMLElement).style.borderColor='#2a2a2a'" @mouseleave="e => (e.currentTarget as HTMLElement).style.borderColor='#1e1e1e'">
                    <div>
                        <p style="font-size:15px; font-weight:600; margin:0 0 4px;">{{ app.job?.title }}</p>
                        <p style="font-size:12px; color:#555; margin:0 0 10px;">{{ app.job?.company?.name }} · {{ app.job?.location }}</p>
                        <span class="status-pill" :class="statusClass(app.status)">{{ statusLabel(app.status) }}</span>
                    </div>
                    <div style="text-align:right;">
                        <p v-if="app.match_score !== undefined" style="font-size:20px; font-weight:800; color:#c8ff00; margin:0;">{{ app.match_score }}%</p>
                        <p style="font-size:11px; color:#555; margin:4px 0 0;">match score</p>
                    </div>
                </div>
                <div v-if="applications.length === 0" style="color:#444; text-align:center; padding:48px; font-size:14px;">No applications yet. <router-link to="/jobs" style="color:#c8ff00; text-decoration:none;">Browse jobs →</router-link></div>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
import { ref, onMounted } from 'vue';
import api from '@/lib/api';
import { statusPill, statusLabel } from '@/lib/applicationStatus';
const loading = ref(true); const applications = ref<any[]>([]);
const statusClass = (s: string) => statusPill(s);
onMounted(async () => {
    try { const { data } = await api.get('/candidate/applications'); applications.value = data.data ?? data; }
    finally { loading.value = false; }
});
</script>
<style scoped>
.status-pill { font-size:11px; font-weight:600; letter-spacing:0.5px; padding:4px 12px; border-radius:9999px; text-transform:capitalize; }
.pill-gray { background:#222; color:#888; }
.pill-blue { background:rgba(59,130,246,0.15); color:#60a5fa; }
.pill-lime { background:rgba(200,255,0,0.1); color:#c8ff00; }
.pill-green { background:rgba(34,197,94,0.1); color:#4ade80; }
.pill-red { background:rgba(239,68,68,0.1); color:#f87171; }
</style>
