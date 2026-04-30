<template>
    <div class="min-h-screen" style="background:#0f0f0f; color:#fff;">
        <!-- Impersonation Banner -->
        <div v-if="isImpersonating" style="background:#dc2626; color:#fff; text-align:center; padding:10px 24px; font-size:13px; font-weight:600; display:flex; align-items:center; justify-content:center; gap:16px;">
            ⚠ You are impersonating a manager account.
            <button @click="exitImpersonation" style="background:#fff; color:#dc2626; border:none; padding:5px 14px; border-radius:6px; cursor:pointer; font-weight:700; font-size:12px;">
                Exit Impersonation
            </button>
        </div>

        <!-- Navbar -->
        <nav style="background:#0f0f0f; border-bottom:1px solid #1e1e1e; position:sticky; top:0; z-index:50;">
            <div style="max-width:1280px; margin:0 auto; padding:0 24px; display:flex; align-items:center; height:64px; gap:32px;">
                <!-- Logo -->
                <router-link to="/" style="display:flex; align-items:center; gap:10px; text-decoration:none; flex-shrink:0;">
                    <div style="width:32px; height:32px; background:#c8ff00; border-radius:8px; display:flex; align-items:center; justify-content:center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#0f0f0f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <span style="font-weight:700; font-size:17px; color:#fff; letter-spacing:-0.3px;">HireFlow<sup style="font-size:10px; color:#c8ff00;">™</sup></span>
                </router-link>

                <!-- Nav Links -->
                <div style="display:flex; align-items:center; gap:28px; flex:1;">
                    <router-link to="/jobs" class="nav-link">Browse Jobs</router-link>
                    <router-link to="/plans" class="nav-link">Pricing</router-link>
                </div>

                <!-- Right side -->
                <div style="display:flex; align-items:center; gap:16px;">
                    <template v-if="auth.isAuthenticated">
                        <NotificationBell />
                        <router-link
                            :to="dashboardRoute"
                            style="color:#ccc; font-size:14px; font-weight:500; text-decoration:none; transition:color 0.2s;"
                            @mouseenter="e => (e.target as HTMLElement).style.color='#fff'"
                            @mouseleave="e => (e.target as HTMLElement).style.color='#ccc'"
                        >Dashboard</router-link>
                        <span style="font-size:13px; font-weight:600; color:#c8ff00; padding:7px 16px; border:1px solid rgba(200,255,0,0.3); border-radius:9999px; white-space:nowrap;">
                            {{ auth.user?.name }}
                        </span>
                        <button @click="handleLogout" class="btn-ghost-sm">Logout</button>
                    </template>
                    <template v-else>
                        <router-link to="/login" class="nav-link">Login</router-link>
                        <router-link to="/register" class="btn-lime">+ POST A JOB</router-link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            <router-view />
        </main>

        <!-- Footer -->
        <footer style="border-top:1px solid #1e1e1e; padding:40px 24px; margin-top:80px;">
            <div style="max-width:1280px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:28px; height:28px; background:#c8ff00; border-radius:6px; display:flex; align-items:center; justify-content:center;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#0f0f0f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <span style="font-weight:600; font-size:15px;">HireFlow</span>
                </div>
                <p style="color:#555; font-size:13px; margin:0;">© 2026 HireFlow. All rights reserved.</p>
                <div style="display:flex; gap:24px;">
                    <a href="#" style="color:#555; font-size:13px; text-decoration:none;">Privacy</a>
                    <a href="#" style="color:#555; font-size:13px; text-decoration:none;">Terms</a>
                    <a href="#" style="color:#555; font-size:13px; text-decoration:none;">Contact</a>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import NotificationBell from '@/components/NotificationBell.vue';

const auth = useAuthStore();
const router = useRouter();

const dashboardRoute = computed(() => {
    if (auth.isManager) return '/manager/dashboard';
    if (auth.isAdmin) return '/admin/dashboard';
    return '/candidate/dashboard';
});

const isImpersonating = computed(() => !!localStorage.getItem('impersonation_original_token'));

function exitImpersonation() {
    const original = localStorage.getItem('impersonation_original_token');
    if (original) {
        localStorage.setItem('auth_token', original);
        localStorage.removeItem('impersonation_original_token');
    }
    window.location.href = '/admin/companies';
}

async function handleLogout() {
    await auth.logout();
    router.push('/');
}
</script>

<style scoped>
.nav-link {
    color: #ccc;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s;
}
.nav-link:hover, .router-link-active.nav-link {
    color: #fff;
}
.btn-lime {
    background: #c8ff00;
    color: #0f0f0f;
    font-size: 13px;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 9999px;
    text-decoration: none;
    letter-spacing: 0.3px;
    transition: background 0.2s;
    white-space: nowrap;
}
.btn-lime:hover {
    background: #b8eb00;
}
.btn-ghost-sm {
    background: transparent;
    color: #ccc;
    font-size: 14px;
    font-weight: 500;
    border: none;
    cursor: pointer;
    padding: 0;
    transition: color 0.2s;
}
.btn-ghost-sm:hover {
    color: #fff;
}
</style>
