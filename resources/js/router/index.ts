import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = createRouter({
    history: createWebHistory(),
    scrollBehavior: () => ({ top: 0 }),
    routes: [
        // Public
        {
            path: '/',
            component: () => import('@/layouts/MainLayout.vue'),
            children: [
                { path: '', name: 'home', component: () => import('@/pages/Home.vue') },
                { path: 'jobs', name: 'jobs', component: () => import('@/pages/Jobs.vue') },
                { path: 'jobs/:id', name: 'job.show', component: () => import('@/pages/JobDetail.vue') },
                { path: 'jobs/:id/apply', name: 'job.apply', component: () => import('@/pages/candidate/Apply.vue'), meta: { requiresAuth: true, role: 'candidate' } },
                { path: 'plans', name: 'plans', component: () => import('@/pages/Plans.vue') },
                { path: 'billing/success', name: 'billing.success', component: () => import('@/pages/billing/Success.vue') },
                { path: 'billing/cancel',  name: 'billing.cancel',  component: () => import('@/pages/billing/Cancel.vue') },
            ],
        },
        // Auth
        {
            path: '/',
            component: () => import('@/layouts/AuthLayout.vue'),
            children: [
                { path: 'login', name: 'login', component: () => import('@/pages/auth/Login.vue') },
                { path: 'register', name: 'register', component: () => import('@/pages/auth/Register.vue') },
            ],
        },
        // Candidate (protected)
        {
            path: '/candidate',
            component: () => import('@/layouts/DashboardLayout.vue'),
            meta: { requiresAuth: true, role: 'candidate' },
            children: [
                { path: 'dashboard', name: 'candidate.dashboard', component: () => import('@/pages/candidate/Dashboard.vue') },
                { path: 'profile', name: 'candidate.profile', component: () => import('@/pages/candidate/Profile.vue') },
                { path: 'applications', name: 'candidate.applications', component: () => import('@/pages/candidate/Applications.vue') },
                { path: 'applications/:id', name: 'candidate.application.show', component: () => import('@/pages/candidate/ApplicationDetail.vue') },
                { path: 'interviews/:roomId', name: 'candidate.interview', component: () => import('@/pages/candidate/InterviewRoom.vue') },
            ],
        },
        // Manager (protected)
        {
            path: '/manager',
            component: () => import('@/layouts/DashboardLayout.vue'),
            meta: { requiresAuth: true, role: 'manager' },
            children: [
                { path: 'dashboard', name: 'manager.dashboard', component: () => import('@/pages/manager/Dashboard.vue') },
                { path: 'jobs', name: 'manager.jobs', component: () => import('@/pages/manager/Jobs.vue') },
                { path: 'jobs/create', name: 'manager.jobs.create', component: () => import('@/pages/manager/JobForm.vue') },
                { path: 'jobs/:id/edit', name: 'manager.jobs.edit', component: () => import('@/pages/manager/JobForm.vue') },
                { path: 'applications', name: 'manager.applications', component: () => import('@/pages/manager/Applications.vue') },
                { path: 'applications/:id', name: 'manager.application.show', component: () => import('@/pages/manager/ApplicationDetail.vue') },
                { path: 'company', name: 'manager.company', component: () => import('@/pages/manager/Company.vue') },
                { path: 'subscription', name: 'manager.subscription', component: () => import('@/pages/manager/Subscription.vue') },
                { path: 'interviews', name: 'manager.interviews', component: () => import('@/pages/manager/InterviewsIndex.vue') },
                { path: 'interviews/:roomId', name: 'manager.interview.room', component: () => import('@/pages/manager/InterviewRoom.vue') },
                { path: 'analytics', name: 'manager.analytics', component: () => import('@/pages/manager/Analytics.vue') },
            ],
        },
        // Admin (protected)
        {
            path: '/admin',
            component: () => import('@/layouts/DashboardLayout.vue'),
            meta: { requiresAuth: true, role: 'super_admin' },
            children: [
                { path: 'dashboard', name: 'admin.dashboard', component: () => import('@/pages/admin/Dashboard.vue') },
                { path: 'companies', name: 'admin.companies', component: () => import('@/pages/admin/Companies.vue') },
                { path: 'candidates', name: 'admin.candidates', component: () => import('@/pages/admin/Candidates.vue') },
                { path: 'jobs', name: 'admin.jobs', component: () => import('@/pages/admin/Jobs.vue') },
                { path: 'plans', name: 'admin.plans', component: () => import('@/pages/admin/Plans.vue') },
                { path: 'audit-log', name: 'admin.audit', component: () => import('@/pages/admin/AuditLog.vue') },
            ],
        },
        // 404
        { path: '/:pathMatch(.*)*', name: 'not-found', component: () => import('@/pages/NotFound.vue') },
    ],
});

// Auth guard
router.beforeEach(async (to) => {
    if (!to.meta.requiresAuth) return true;

    const auth = useAuthStore();

    if (!auth.token) return { name: 'login' };

    if (!auth.user) {
        try {
            await auth.fetchUser();
        } catch {
            auth.clearToken();
            return { name: 'login' };
        }
    }

    if (to.meta.role && auth.user?.account_type !== to.meta.role) {
        return { name: 'home' };
    }

    return true;
});

export default router;

