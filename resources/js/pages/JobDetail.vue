<template>
    <div v-if="loading" style="padding:80px; text-align:center; color:#555;">Loading...</div>
    <div v-else-if="!job" style="padding:80px; text-align:center; color:#555;">Job not found.</div>
    <div v-else>
        <!-- Breadcrumb -->
        <div style="max-width:1280px; margin:0 auto; padding:20px 24px;">
            <nav style="font-size:13px; color:#555; display:flex; align-items:center; gap:8px;">
                <router-link to="/" style="color:#555; text-decoration:none; transition:color 0.2s;" @mouseenter="e => (e.target as HTMLElement).style.color='#fff'" @mouseleave="e => (e.target as HTMLElement).style.color='#555'">Home</router-link>
                <span>›</span>
                <router-link to="/jobs" style="color:#555; text-decoration:none; transition:color 0.2s;" @mouseenter="e => (e.target as HTMLElement).style.color='#fff'" @mouseleave="e => (e.target as HTMLElement).style.color='#555'">Jobs</router-link>
                <span>›</span>
                <span style="color:#fff;">{{ job.title }}</span>
            </nav>
        </div>

        <!-- Lime Hero Banner -->
        <div style="background:#c8ff00; padding:40px 24px; margin-bottom:40px;">
            <div style="max-width:1280px; margin:0 auto;">
                <h1 style="font-size:clamp(28px, 4vw, 48px); font-weight:900; color:#0f0f0f; margin:0 0 12px; letter-spacing:-1.5px;">{{ job.title }}</h1>
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:32px;">
                    <div style="width:28px; height:28px; background:#fff; border-radius:6px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <img v-if="job.company?.logo_url" :src="job.company.logo_url" style="width:100%; height:100%; object-fit:cover;" />
                        <span v-else style="font-size:11px; font-weight:700; color:#0f0f0f;">{{ job.company?.name?.charAt(0) }}</span>
                    </div>
                    <span style="font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:2px; color:#333;">{{ job.company?.name }}</span>
                </div>
                <div style="display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:24px;">
                    <div style="display:flex; gap:48px; flex-wrap:wrap;">
                        <div v-if="job.salary_min">
                            <p style="font-size:20px; font-weight:800; color:#0f0f0f; margin:0;">${{ formatSalary(job.salary_min) }} – ${{ formatSalary(job.salary_max) }}/yr</p>
                            <p style="font-size:10px; font-weight:600; letter-spacing:2px; color:#555; margin:4px 0 0; text-transform:uppercase;">Pay Range</p>
                        </div>
                        <div v-if="job.type">
                            <p style="font-size:20px; font-weight:800; color:#0f0f0f; margin:0; text-transform:capitalize;">{{ job.type }}</p>
                            <p style="font-size:10px; font-weight:600; letter-spacing:2px; color:#555; margin:4px 0 0; text-transform:uppercase;">Job Type</p>
                        </div>
                        <div v-if="job.location">
                            <p style="font-size:20px; font-weight:800; color:#0f0f0f; margin:0;">{{ job.location }}</p>
                            <p style="font-size:10px; font-weight:600; letter-spacing:2px; color:#555; margin:4px 0 0; text-transform:uppercase;">Work Arrangement</p>
                        </div>
                        <div v-if="job.experience_level">
                            <p style="font-size:20px; font-weight:800; color:#0f0f0f; margin:0; text-transform:capitalize;">{{ job.experience_level }}</p>
                            <p style="font-size:10px; font-weight:600; letter-spacing:2px; color:#555; margin:4px 0 0; text-transform:uppercase;">Experience</p>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <button @click="applyNow" style="background:#0f0f0f; color:#fff; font-size:15px; font-weight:700; padding:16px 32px; border-radius:9999px; border:none; cursor:pointer; display:flex; align-items:center; gap:10px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                            Apply Now
                        </button>
                        <p style="font-size:12px; color:#555; margin:8px 0 0; display:flex; align-items:center; justify-content:flex-end; gap:4px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Posted {{ formatDate(job.created_at) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content + Sidebar -->
        <div style="max-width:1280px; margin:0 auto; padding:0 24px 80px; display:grid; grid-template-columns:1fr 320px; gap:32px; align-items:start;">
            <!-- Main Content -->
            <div style="display:flex; flex-direction:column; gap:24px;">
                <!-- Description -->
                <div v-if="job.description" style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:32px;">
                    <p style="font-size:16px; color:#ccc; line-height:1.9; white-space:pre-line; margin:0;">{{ job.description }}</p>
                </div>

                <!-- Skills / Requirements (from screening questions as skills demo) -->
                <div v-if="job.screening_questions?.length" style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:28px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:20px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#c8ff00" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        <h3 style="font-size:11px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:#c8ff00; margin:0;">Screening Questions</h3>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:14px;">
                        <div v-for="q in job.screening_questions" :key="q.id" style="padding:16px; background:#1a1a1a; border-radius:10px; border:1px solid #222;">
                            <p style="font-size:14px; color:#ddd; margin:0 0 8px;">{{ q.question }}</p>
                            <span style="font-size:11px; color:#555; text-transform:uppercase; letter-spacing:1px;">{{ q.type?.replace('_', ' ') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Apply CTA -->
                <div style="background:linear-gradient(135deg, #1a2a1a, #141414); border:1px solid rgba(200,255,0,0.15); border-radius:16px; padding:32px; text-align:center;">
                    <h3 style="font-size:20px; font-weight:700; margin:0 0 12px;">Interested in this role?</h3>
                    <p style="color:#666; font-size:14px; margin:0 0 24px;">Apply now and our AI will match your profile to this position.</p>
                    <button @click="applyNow" style="background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px 36px; border-radius:9999px; border:none; cursor:pointer;">
                        Apply Now →
                    </button>
                </div>
            </div>

            <!-- Sidebar -->
            <div style="display:flex; flex-direction:column; gap:20px; position:sticky; top:84px;">
                <!-- Company card -->
                <div style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:24px; text-align:center;">
                    <div style="width:80px; height:80px; background:#1e1e1e; border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; overflow:hidden;">
                        <img v-if="job.company?.logo_url" :src="job.company.logo_url" style="width:100%; height:100%; object-fit:cover;" />
                        <span v-else style="font-size:28px; font-weight:700; color:#fff;">{{ job.company?.name?.charAt(0) }}</span>
                    </div>
                    <h3 style="font-size:16px; font-weight:700; margin:0 0 4px;">{{ job.company?.name }}</h3>
                    <p style="font-size:13px; color:#555; margin:0 0 20px;">{{ job.title }}</p>
                    <div style="border-top:1px solid #1e1e1e; padding-top:16px; display:flex; flex-direction:column; gap:12px;">
                        <div style="display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:8px; color:#555; font-size:12px; text-transform:uppercase; letter-spacing:1px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/></svg>
                                Company
                            </div>
                            <span style="font-size:13px; font-weight:500; color:#fff;">{{ job.company?.name }}</span>
                        </div>
                        <div style="display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:8px; color:#555; font-size:12px; text-transform:uppercase; letter-spacing:1px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                Location
                            </div>
                            <span style="font-size:13px; font-weight:500; color:#fff;">{{ job.location || '—' }}</span>
                        </div>
                        <div style="display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:8px; color:#555; font-size:12px; text-transform:uppercase; letter-spacing:1px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                Job Type
                            </div>
                            <span style="font-size:13px; font-weight:500; color:#fff; text-transform:capitalize;">{{ job.type || '—' }}</span>
                        </div>
                        <div v-if="job.experience_level" style="display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:8px; color:#555; font-size:12px; text-transform:uppercase; letter-spacing:1px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                                Experience
                            </div>
                            <span style="font-size:13px; font-weight:500; color:#fff; text-transform:capitalize;">{{ job.experience_level }}</span>
                        </div>
                        <div v-if="job.salary_min" style="display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:8px; color:#555; font-size:12px; text-transform:uppercase; letter-spacing:1px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                Salary
                            </div>
                            <span style="font-size:13px; font-weight:500; color:#c8ff00;">${{ formatSalary(job.salary_min) }}–${{ formatSalary(job.salary_max) }}/yr</span>
                        </div>
                    </div>
                </div>

                <!-- Apply button in sidebar -->
                <button @click="applyNow" style="width:100%; background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:16px; border-radius:14px; border:none; cursor:pointer; transition:background 0.2s;">
                    Apply Now →
                </button>

                <!-- Similar roles -->
                <div v-if="similarJobs.length" style="background:#141414; border:1px solid #1e1e1e; border-radius:16px; padding:24px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:16px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#c8ff00" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/></svg>
                        <h4 style="font-size:11px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:#c8ff00; margin:0;">Similar Roles</h4>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div
                            v-for="sj in similarJobs"
                            :key="sj.id"
                            @click="$router.push(`/jobs/${sj.id}`)"
                            style="display:flex; gap:12px; align-items:flex-start; cursor:pointer; padding:10px; border-radius:10px; transition:background 0.2s;"
                            @mouseenter="e => (e.currentTarget as HTMLElement).style.background='#1a1a1a'"
                            @mouseleave="e => (e.currentTarget as HTMLElement).style.background='transparent'"
                        >
                            <div style="width:36px; height:36px; background:#1e1e1e; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; overflow:hidden;">
                                <span style="font-size:14px; font-weight:700; color:#fff;">{{ sj.company?.name?.charAt(0) }}</span>
                            </div>
                            <div>
                                <p style="font-size:13px; font-weight:600; color:#fff; margin:0 0 2px; line-height:1.3;">{{ sj.title }}</p>
                                <p style="font-size:11px; color:#555; margin:0 0 2px;">{{ sj.company?.name }}</p>
                                <p v-if="sj.salary_min" style="font-size:11px; color:#c8ff00; margin:0;">${{ formatSalary(sj.salary_min) }} – ${{ formatSalary(sj.salary_max) }}/yr</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useJobStore, type Job } from '@/stores/jobs';
import { useAuthStore } from '@/stores/auth';
import api from '@/lib/api';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const jobStore = useJobStore();

const loading = ref(true);
const job = ref<Job | null>(null);
const similarJobs = ref<Job[]>([]);

async function loadJob() {
    loading.value = true;
    try {
        await jobStore.fetchJob(Number(route.params.id));
        job.value = jobStore.currentJob;
        // Load similar jobs
        await jobStore.fetchPublicJobs({ per_page: 4 });
        similarJobs.value = jobStore.jobs.filter(j => j.id !== job.value?.id).slice(0, 4);
    } finally {
        loading.value = false;
    }
}

async function applyNow() {
    if (!auth.isAuthenticated) {
        localStorage.setItem('returnUrl', `/jobs/${route.params.id}/apply`);
        router.push('/login');
        return;
    }
    if (!auth.isCandidate) {
        alert('Only candidates can apply for jobs.');
        return;
    }
    router.push(`/jobs/${route.params.id}/apply`);
}

function formatSalary(val: number | null | undefined) {
    if (!val) return '?';
    return (val / 1000).toFixed(0) + 'K';
}

function formatDate(dateStr: string) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    const diff = Date.now() - d.getTime();
    const days = Math.floor(diff / 86400000);
    if (days === 0) return 'today';
    if (days === 1) return 'yesterday';
    if (days < 7) return `${days} days ago`;
    if (days < 30) return `${Math.floor(days / 7)} week(s) ago`;
    return `${Math.floor(days / 30)} month(s) ago`;
}

onMounted(loadJob);
watch(() => route.params.id, loadJob);
</script>
