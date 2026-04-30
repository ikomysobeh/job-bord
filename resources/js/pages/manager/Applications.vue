<template>
    <div style="padding:48px 24px;">
        <div style="max-width:1000px; margin:0 auto;">
            <h1 style="font-size:28px; font-weight:800; margin:0 0 24px;">Applications</h1>

            <!-- Filter / Sort bar -->
            <div style="background:#141414; border:1px solid #1e1e1e; border-radius:14px; padding:16px 20px; margin-bottom:24px; display:flex; flex-wrap:wrap; gap:12px; align-items:center;">
                <!-- Job filter -->
                <div style="display:flex; flex-direction:column; gap:4px; flex:1; min-width:160px;">
                    <span style="font-size:11px; color:#666; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Job</span>
                    <select v-model="filterJob" @change="load" style="background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:12px; padding:7px 10px; border-radius:8px; outline:none; cursor:pointer;">
                        <option value="">All jobs</option>
                        <option v-for="j in jobs" :key="j.id" :value="j.id">{{ j.title }}</option>
                    </select>
                </div>

                <!-- Status filter -->
                <div style="display:flex; flex-direction:column; gap:4px; flex:1; min-width:140px;">
                    <span style="font-size:11px; color:#666; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Status</span>
                    <select v-model="filterStatus" @change="load" style="background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:12px; padding:7px 10px; border-radius:8px; outline:none; cursor:pointer;">
                        <option value="">All statuses</option>
                        <option value="pending">Pending</option>
                        <option value="viewed">Viewed</option>
                        <option value="shortlisted">Shortlisted</option>
                        <option value="hired">Hired</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

                <!-- Sort by -->
                <div style="display:flex; flex-direction:column; gap:4px; flex:1; min-width:150px;">
                    <span style="font-size:11px; color:#666; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Sort by</span>
                    <select v-model="sortBy" @change="load" style="background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:12px; padding:7px 10px; border-radius:8px; outline:none; cursor:pointer;">
                        <option value="match_score">Match Score</option>
                        <option value="created_at">Date Applied</option>
                    </select>
                </div>

                <!-- Sort direction -->
                <div style="display:flex; flex-direction:column; gap:4px;">
                    <span style="font-size:11px; color:#666; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Order</span>
                    <div style="display:flex; border:1px solid #2a2a2a; border-radius:8px; overflow:hidden;">
                        <button @click="sortDir = 'desc'; load()" type="button" :style="sortDir === 'desc' ? activeDir : inactiveDir">↓ Desc</button>
                        <button @click="sortDir = 'asc'; load()" type="button" :style="sortDir === 'asc' ? activeDir : inactiveDir">↑ Asc</button>
                    </div>
                </div>

                <!-- Clear filters -->
                <div style="display:flex; flex-direction:column; gap:4px; justify-content:flex-end;">
                    <span style="font-size:11px; color:transparent; font-weight:600;">-</span>
                    <button @click="clearFilters" type="button" style="font-size:12px; color:#666; background:none; border:1px solid #2a2a2a; border-radius:8px; padding:7px 14px; cursor:pointer; white-space:nowrap;">Clear</button>
                </div>
            </div>

            <!-- Result count -->
            <p v-if="!loading" style="font-size:12px; color:#555; margin:0 0 16px;">
                {{ total }} result{{ total !== 1 ? 's' : '' }}
            </p>

            <div v-if="loading" style="color:#555; text-align:center; padding:48px;">Loading...</div>
            <div v-else style="display:flex; flex-direction:column; gap:12px;">
                <div v-for="app in applications" :key="app.id" style="background:#141414; border:1px solid #1e1e1e; border-radius:14px; padding:20px 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                    <div>
                        <p style="font-size:15px; font-weight:600; margin:0 0 4px;">{{ app.candidate?.name }}</p>
                        <p style="font-size:12px; color:#555; margin:0 0 8px;">Applied for: {{ app.job?.title }}</p>
                        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                            <span class="status-pill" :class="statusClass(app.status)">{{ app.status }}</span>
                            <span v-if="app.match_score !== undefined" style="font-size:11px; font-weight:700; color:#c8ff00; padding:3px 10px; background:rgba(200,255,0,0.08); border-radius:9999px;">{{ app.match_score }}% match</span>
                            <span style="font-size:11px; color:#555;">{{ formatDate(app.created_at) }}</span>
                        </div>
                    </div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                        <router-link :to="`/manager/applications/${app.id}`" style="font-size:12px; color:#888; text-decoration:none; padding:6px 14px; border:1px solid #2a2a2a; border-radius:8px;">View</router-link>
                        <select @change="updateStatus(app, ($event.target as HTMLSelectElement).value)" :value="app.status" style="background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:12px; padding:8px 12px; border-radius:8px; cursor:pointer; outline:none;">
                            <option value="pending">Pending</option>
                            <option value="viewed">Viewed</option>
                            <option value="shortlisted">Shortlisted</option>
                            <option value="hired">Hired</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div v-if="applications.length === 0" style="color:#444; text-align:center; padding:48px; font-size:14px;">No applications found.</div>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
import { ref, onMounted } from 'vue';
import api from '@/lib/api';
import { statusPill } from '@/lib/applicationStatus';

const loading    = ref(true);
const applications = ref<any[]>([]);
const jobs       = ref<any[]>([]);
const total      = ref(0);

// Filters & sort
const filterJob    = ref<number | ''>('');
const filterStatus = ref('');
const sortBy       = ref('match_score');
const sortDir      = ref('desc');

const activeDir   = 'font-size:12px; padding:6px 12px; background:#c8ff00; color:#0f0f0f; border:none; cursor:pointer; font-weight:700;';
const inactiveDir = 'font-size:12px; padding:6px 12px; background:#0f0f0f; color:#666; border:none; cursor:pointer;';

const statusClass = (s: string) => statusPill(s);

function formatDate(iso: string): string {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
}

async function load() {
    loading.value = true;
    try {
        const params: Record<string, any> = {
            sort_by:  sortBy.value,
            sort_dir: sortDir.value,
        };
        if (filterJob.value)    params.job_id = filterJob.value;
        if (filterStatus.value) params.status = filterStatus.value;

        const { data } = await api.get('/manager/applications', { params });
        applications.value = data.data ?? data;
        total.value = data.meta?.total ?? applications.value.length;
    } finally {
        loading.value = false;
    }
}

function clearFilters() {
    filterJob.value    = '';
    filterStatus.value = '';
    sortBy.value       = 'match_score';
    sortDir.value      = 'desc';
    load();
}

async function updateStatus(app: any, status: string) {
    try {
        await api.put(`/manager/applications/${app.id}/status`, { status });
        app.status = status;
    } catch (e: any) {
        alert(e.response?.data?.message ?? 'Failed to update status.');
    }
}

onMounted(async () => {
    // Load jobs for the filter dropdown in parallel with applications
    const [, jobsRes] = await Promise.allSettled([
        load(),
        api.get('/manager/jobs'),
    ]);
    if (jobsRes.status === 'fulfilled') {
        const d = jobsRes.value.data;
        jobs.value = d.data ?? d;
    }
});
</script>
<style scoped>
.status-pill { font-size:11px; font-weight:600; letter-spacing:0.5px; padding:4px 12px; border-radius:9999px; text-transform:capitalize; }
.pill-gray  { background:#222; color:#888; }
.pill-blue  { background:rgba(59,130,246,0.15); color:#60a5fa; }
.pill-lime  { background:rgba(200,255,0,0.1); color:#c8ff00; }
.pill-green { background:rgba(34,197,94,0.1); color:#4ade80; }
.pill-red   { background:rgba(239,68,68,0.1); color:#f87171; }
</style>
