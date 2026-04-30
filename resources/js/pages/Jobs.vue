<template>
    <div style="min-height:100vh; padding:48px 24px;">
        <div style="max-width:1280px; margin:0 auto;">
            <!-- Header -->
            <div style="margin-bottom:40px;">
                <h1 style="font-size:40px; font-weight:800; letter-spacing:-1.5px; margin:0 0 8px;">Browse Jobs</h1>
                <p style="color:#666; font-size:15px; margin:0;">{{ total }} positions available</p>
            </div>

            <!-- Search + Filters -->
            <div style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:20px 24px; margin-bottom:36px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                <div style="flex:1; min-width:220px; position:relative;">
                    <svg style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#555;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    <input
                        v-model="search"
                        @input="debouncedFetch"
                        type="text"
                        placeholder="Search job title, skill..."
                        style="width:100%; background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:14px; padding:11px 14px 11px 40px; border-radius:10px; outline:none; box-sizing:border-box;"
                    />
                </div>
                <select v-model="filters.type" @change="fetchJobs" class="filter-select">
                    <option value="">All Types</option>
                    <option value="full_time">Full-Time</option>
                    <option value="part_time">Part-Time</option>
                    <option value="contract">Contract</option>
                    <option value="internship">Internship</option>
                </select>
                <select v-model="filters.work_arrangement" @change="fetchJobs" class="filter-select">
                    <option value="">All Arrangements</option>
                    <option value="remote">Remote</option>
                    <option value="hybrid">Hybrid</option>
                    <option value="on-site">On-Site</option>
                </select>
                <select v-model="filters.experience_level" @change="fetchJobs" class="filter-select">
                    <option value="">All Levels</option>
                    <option value="junior">Junior</option>
                    <option value="mid">Mid-Level</option>
                    <option value="senior">Senior-Level</option>
                </select>
                <button v-if="hasFilters" @click="clearFilters" style="background:transparent; border:1px solid #2a2a2a; color:#888; font-size:13px; padding:11px 16px; border-radius:10px; cursor:pointer;">
                    Clear
                </button>
            </div>

            <!-- Jobs Grid -->
            <div v-if="loading" style="display:grid; gap:12px;">
                <div v-for="i in 8" :key="i" style="background:#141414; border-radius:14px; height:100px; animation:pulse 1.5s ease-in-out infinite;"></div>
            </div>

            <div v-else-if="jobs.length === 0" style="text-align:center; padding:80px 0; color:#444;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 16px; display:block;"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                <p style="font-size:16px;">No jobs found matching your criteria.</p>
            </div>

            <div v-else style="display:grid; gap:12px;">
                <div
                    v-for="job in jobs"
                    :key="job.id"
                    class="job-row"
                    @click="$router.push(`/jobs/${job.id}`)"
                >
                    <!-- Company logo -->
                    <div style="width:48px; height:48px; background:#1e1e1e; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; overflow:hidden;">
                        <img v-if="job.company?.logo_url" :src="job.company.logo_url" style="width:100%; height:100%; object-fit:cover;" />
                        <span v-else style="font-size:18px; font-weight:700; color:#fff;">{{ job.company?.name?.charAt(0) }}</span>
                    </div>

                    <!-- Job info -->
                    <div style="flex:1; min-width:0;">
                        <div style="display:flex; align-items:baseline; gap:12px; flex-wrap:wrap; margin-bottom:6px;">
                            <h3 style="font-size:16px; font-weight:600; margin:0; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ job.title }}</h3>
                            <span style="font-size:12px; color:#555; flex-shrink:0;">{{ job.company?.name }}</span>
                        </div>
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <span v-if="job.location" class="pill">📍 {{ job.location }}</span>
                            <span v-if="job.type" class="pill">{{ job.type }}</span>
                            <span v-if="job.experience_level" class="pill">{{ job.experience_level }}</span>
                            <span v-if="job.salary_min" class="pill pill-green">${{ formatSalary(job.salary_min) }} – ${{ formatSalary(job.salary_max) }}/yr</span>
                        </div>
                    </div>

                    <!-- Right: date + action -->
                    <div style="text-align:right; flex-shrink:0; display:flex; flex-direction:column; align-items:flex-end; gap:10px;">
                        <span style="font-size:12px; color:#444;">{{ formatDate(job.created_at) }}</span>
                        <button class="btn-view">VIEW JOB ↗</button>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="lastPage > 1" style="display:flex; justify-content:center; align-items:center; gap:8px; margin-top:48px;">
                <button
                    v-for="page in lastPage"
                    :key="page"
                    @click="goToPage(page)"
                    :style="currentPage === page ? 'background:#c8ff00; color:#0f0f0f; font-weight:700;' : 'background:#1a1a1a; color:#fff;'"
                    style="width:36px; height:36px; border-radius:8px; border:1px solid #2a2a2a; font-size:14px; cursor:pointer;"
                >{{ page }}</button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useJobStore, type Job } from '@/stores/jobs';

const jobStore = useJobStore();
const loading = ref(true);
const search = ref('');
const currentPage = ref(1);
const lastPage = ref(1);
const total = ref(0);
const jobs = ref<Job[]>([]);

const filters = ref({
    type: '',
    work_arrangement: '',
    experience_level: '',
});

const hasFilters = computed(() =>
    !!search.value || !!filters.value.type || !!filters.value.work_arrangement || !!filters.value.experience_level
);

let debounceTimer: ReturnType<typeof setTimeout>;
function debouncedFetch() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchJobs, 400);
}

async function fetchJobs(page = 1) {
    loading.value = true;
    currentPage.value = page;
    try {
        await jobStore.fetchPublicJobs({
            search: search.value,
            type: filters.value.type,
            work_arrangement: filters.value.work_arrangement,
            experience_level: filters.value.experience_level,
            page,
            per_page: 15,
        });
        jobs.value = jobStore.jobs;
        lastPage.value = jobStore.pagination?.last_page ?? 1;
        total.value = jobStore.pagination?.total ?? 0;
    } finally {
        loading.value = false;
    }
}

function goToPage(page: number) {
    fetchJobs(page);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function clearFilters() {
    search.value = '';
    filters.value = { type: '', work_arrangement: '', experience_level: '' };
    fetchJobs();
}

function formatSalary(val: number | null | undefined) {
    if (!val) return '?';
    return (val / 1000).toFixed(0) + 'K';
}

function formatDate(dateStr: string) {
    const d = new Date(dateStr);
    const diff = Date.now() - d.getTime();
    const days = Math.floor(diff / 86400000);
    if (days === 0) return 'Today';
    if (days === 1) return 'Yesterday';
    if (days < 7) return `${days} days ago`;
    if (days < 30) return `${Math.floor(days / 7)} weeks ago`;
    return `${Math.floor(days / 30)} months ago`;
}

onMounted(() => fetchJobs());
</script>

<style scoped>
.job-row {
    background: #141414;
    border: 1px solid #1e1e1e;
    border-radius: 14px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
}
.job-row:hover {
    border-color: #2a2a2a;
    background: #181818;
}
.pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #1e1e1e;
    border: 1px solid #2a2a2a;
    color: #888;
    font-size: 11px;
    font-weight: 500;
    padding: 3px 10px;
    border-radius: 9999px;
}
.pill-green {
    border-color: rgba(200, 255, 0, 0.2);
    color: #c8ff00;
    background: rgba(200, 255, 0, 0.05);
}
.btn-view {
    background: #1e1e1e;
    border: 1px solid #2a2a2a;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    padding: 7px 14px;
    border-radius: 9999px;
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s;
}
.btn-view:hover {
    background: #c8ff00;
    color: #0f0f0f;
    border-color: #c8ff00;
}
.filter-select {
    background: #0f0f0f;
    border: 1px solid #2a2a2a;
    color: #fff;
    font-size: 13px;
    padding: 11px 14px;
    border-radius: 10px;
    outline: none;
    cursor: pointer;
    min-width: 130px;
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
</style>
