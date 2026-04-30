<template>
    <div>
        <!-- Hero Section -->
        <section style="position:relative; overflow:hidden; padding:100px 24px 80px; background:linear-gradient(135deg, #0f0f0f 0%, #141414 50%, #0a1a0a 100%);">
            <!-- Background blobs -->
            <div style="position:absolute; top:-100px; right:-100px; width:500px; height:500px; background:radial-gradient(circle, rgba(200,255,0,0.08) 0%, transparent 70%); pointer-events:none;"></div>
            <div style="position:absolute; bottom:-50px; left:-50px; width:400px; height:400px; background:radial-gradient(circle, rgba(100,50,200,0.06) 0%, transparent 70%); pointer-events:none;"></div>

            <div style="max-width:1280px; margin:0 auto; position:relative;">
                <p style="text-transform:uppercase; letter-spacing:3px; font-size:11px; color:#666; margin-bottom:20px; font-weight:500;">
                    THE #1 JOB BOARD FOR AI-FLUENT PROFESSIONALS
                </p>
                <h1 style="font-size:clamp(48px, 7vw, 88px); font-weight:900; line-height:1.0; letter-spacing:-3px; margin:0 0 28px; max-width:900px;">
                    Your <span style="color:#c8ff00;">dream career</span><br>starts here.
                </h1>
                <p style="font-size:18px; color:#999; max-width:520px; line-height:1.6; margin-bottom:44px;">
                    Connect with top companies and find the perfect role. Smart matching, AI screening, and instant interviews — all in one platform.
                </p>
                <div style="display:flex; gap:16px; flex-wrap:wrap;">
                    <router-link to="/jobs" style="display:inline-flex; align-items:center; gap:10px; background:#1a1a1a; border:1px solid #2a2a2a; color:#fff; font-size:15px; font-weight:600; padding:14px 28px; border-radius:9999px; text-decoration:none; transition:border-color 0.2s;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        Browse Jobs
                    </router-link>
                    <router-link to="/register" style="display:inline-flex; align-items:center; gap:8px; background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px 28px; border-radius:9999px; text-decoration:none; transition:background 0.2s;">
                        Hire Talent
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </router-link>
                </div>

                <!-- Stats -->
                <div style="display:flex; gap:48px; margin-top:64px; flex-wrap:wrap;">
                    <div>
                        <p style="font-size:32px; font-weight:800; color:#c8ff00; margin:0;">3,000+</p>
                        <p style="font-size:13px; color:#555; margin:4px 0 0; text-transform:uppercase; letter-spacing:1px;">Active Candidates</p>
                    </div>
                    <div>
                        <p style="font-size:32px; font-weight:800; color:#fff; margin:0;">500+</p>
                        <p style="font-size:13px; color:#555; margin:4px 0 0; text-transform:uppercase; letter-spacing:1px;">Companies Hiring</p>
                    </div>
                    <div>
                        <p style="font-size:32px; font-weight:800; color:#fff; margin:0;">98%</p>
                        <p style="font-size:13px; color:#555; margin:4px 0 0; text-transform:uppercase; letter-spacing:1px;">Match Accuracy</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Email CTA Banner -->
        <section style="background:#141414; border-top:1px solid #1e1e1e; border-bottom:1px solid #1e1e1e; padding:48px 24px;">
            <div style="max-width:1280px; margin:0 auto; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:32px;">
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <input
                        v-model="emailInput"
                        type="email"
                        placeholder="Enter your email"
                        style="background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:14px; padding:12px 20px; border-radius:9999px; width:280px; outline:none;"
                    />
                    <button style="background:#1a1a1a; border:1px solid #2a2a2a; color:#fff; font-size:14px; font-weight:600; padding:12px 24px; border-radius:9999px; cursor:pointer; display:flex; align-items:center; gap:8px;">
                        Sign Up
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
                <div style="max-width:340px;">
                    <p style="font-size:20px; font-weight:700; color:#fff; margin:0; line-height:1.3;">Get the latest jobs directly in your inbox.</p>
                </div>
            </div>
        </section>

        <!-- Featured Jobs -->
        <section style="padding:80px 24px;">
            <div style="max-width:1280px; margin:0 auto;">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:36px;">
                    <div style="width:10px; height:10px; background:#c8ff00;"></div>
                    <h2 style="font-size:18px; font-weight:700; margin:0; color:#fff;">Featured Jobs</h2>
                </div>

                <div v-if="loading" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(520px, 1fr)); gap:20px;">
                    <div v-for="i in 4" :key="i" style="background:#1a1a1a; border-radius:16px; height:180px; animation:pulse 1.5s ease-in-out infinite;"></div>
                </div>

                <div v-else style="display:grid; grid-template-columns:repeat(auto-fill, minmax(520px, 1fr)); gap:20px;">
                    <div
                        v-for="(job, idx) in featuredJobs"
                        :key="job.id"
                        :style="cardStyle(idx)"
                        @mouseenter="e => hoverCard(e, true)"
                        @mouseleave="e => hoverCard(e, false)"
                        style="border-radius:16px; padding:28px 32px; cursor:pointer; transition:transform 0.2s, box-shadow 0.2s;"
                        @click="$router.push(`/jobs/${job.id}`)"
                    >
                        <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:16px;">
                            <div>
                                <div style="display:flex; align-items:center; gap:12px; margin-bottom:10px;">
                                    <div style="width:36px; height:36px; background:rgba(0,0,0,0.3); border-radius:8px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                        <img v-if="job.company?.logo_url" :src="job.company.logo_url" style="width:100%; height:100%; object-fit:cover;" />
                                        <span v-else style="font-size:14px; font-weight:700; color:#fff;">{{ job.company?.name?.charAt(0) }}</span>
                                    </div>
                                    <span style="font-size:11px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.6);">{{ job.company?.name }}</span>
                                </div>
                                <h3 style="font-size:20px; font-weight:700; margin:0 0 6px; color:#fff;">{{ job.title }}</h3>
                                <p style="font-size:13px; color:rgba(255,255,255,0.5); margin:0;">{{ job.location }}</p>
                            </div>
                            <p v-if="job.salary_min" style="font-size:14px; font-weight:600; color:#fff; white-space:nowrap;">
                                ${{ formatSalary(job.salary_min) }} – ${{ formatSalary(job.salary_max) }}/yr
                            </p>
                        </div>
                        <div style="display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                <span v-if="job.work_arrangement" class="pill-dark">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                                    {{ job.work_arrangement?.toUpperCase() }}
                                </span>
                                <span class="pill-dark">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                                    {{ job.type?.toUpperCase() }}
                                </span>
                                <span v-if="job.experience_level" class="pill-dark">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                    {{ job.experience_level?.toUpperCase() }}
                                </span>
                            </div>
                            <button style="background:rgba(0,0,0,0.4); color:#fff; border:none; font-size:12px; font-weight:700; letter-spacing:1px; padding:10px 18px; border-radius:9999px; cursor:pointer; display:flex; align-items:center; gap:6px;">
                                VIEW JOB
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div style="text-align:center; margin-top:48px;">
                    <router-link to="/jobs" style="display:inline-flex; align-items:center; gap:8px; background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px 32px; border-radius:9999px; text-decoration:none;">
                        View All Jobs
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
                    </router-link>
                </div>
            </div>
        </section>

        <!-- Employer CTA Section -->
        <section style="background:#141414; border-top:1px solid #1e1e1e; padding:80px 24px;">
            <div style="max-width:1280px; margin:0 auto; display:flex; align-items:center; gap:64px; flex-wrap:wrap;">
                <!-- Hex logo graphic -->
                <div style="flex-shrink:0;">
                    <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                        <g>
                            <polygon points="100,20 140,42.5 140,87.5 100,110 60,87.5 60,42.5" fill="#c8ff00" opacity="0.9"/>
                            <polygon points="140,42.5 180,65 180,110 140,132.5 100,110 140,87.5" fill="#a8d900" opacity="0.8"/>
                            <polygon points="60,87.5 100,110 100,155 60,177.5 20,155 20,110" fill="#a8d900" opacity="0.8"/>
                            <polygon points="100,110 140,132.5 140,177.5 100,200 60,177.5 60,155" fill="#c8ff00" opacity="0.7"/>
                        </g>
                    </svg>
                </div>
                <div style="flex:1; min-width:280px;">
                    <div style="display:inline-flex; background:#1a2a1a; border:1px solid #2a4a2a; border-radius:9999px; padding:6px 16px; margin-bottom:24px;">
                        <span style="font-size:12px; font-weight:600; color:#c8ff00; text-transform:uppercase; letter-spacing:1px;">Employers</span>
                    </div>
                    <h2 style="font-size:40px; font-weight:800; color:#fff; margin:0 0 20px; line-height:1.1; letter-spacing:-1px;">Reach 3,000+ qualified developers</h2>
                    <p style="font-size:16px; color:#666; line-height:1.7; margin-bottom:32px;">Our platform is built for companies that need top talent. AI-powered screening automatically filters candidates so your team only reviews the best matches.</p>
                    <router-link to="/register" style="display:inline-flex; align-items:center; gap:8px; background:#fff; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px 28px; border-radius:9999px; text-decoration:none;">
                        Post a Job
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </router-link>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useJobStore, type Job } from '@/stores/jobs';

const jobStore = useJobStore();
const loading = ref(true);
const emailInput = ref('');

const gradients = [
    'linear-gradient(135deg, #1a2a3a, #0d1a2a)',
    'linear-gradient(135deg, #2a1a3a, #1a0d2a)',
    'linear-gradient(135deg, #1a3a2a, #0d2a1a)',
    'linear-gradient(135deg, #3a2a1a, #2a1a0d)',
    'linear-gradient(135deg, #1a1a3a, #0d0d2a)',
    'linear-gradient(135deg, #2a3a1a, #1a2a0d)',
];

const featuredJobs = ref<Job[]>([]);

function cardStyle(idx: number) {
    return `background:${gradients[idx % gradients.length]}; border:1px solid rgba(255,255,255,0.06);`;
}

function hoverCard(e: MouseEvent, enter: boolean) {
    const el = e.currentTarget as HTMLElement;
    el.style.transform = enter ? 'translateY(-3px)' : 'translateY(0)';
    el.style.boxShadow = enter ? '0 12px 40px rgba(0,0,0,0.4)' : 'none';
}

function formatSalary(val: number | null | undefined) {
    if (!val) return '?';
    return (val / 1000).toFixed(0) + 'K';
}

onMounted(async () => {
    try {
        await jobStore.fetchPublicJobs({ per_page: 6 });
        featuredJobs.value = jobStore.jobs;
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.pill-dark {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: rgba(0,0,0,0.35);
    border: 1px solid rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.7);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.8px;
    padding: 5px 12px;
    border-radius: 9999px;
    text-transform: uppercase;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
</style>
