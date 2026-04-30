<template>
    <div class="dashboard-shell">

        <!-- Impersonation Banner -->
        <div v-if="isImpersonating" class="impersonation-bar">
            ⚠ You are impersonating a manager account.
            <button @click="exitImpersonation" class="impersonation-exit">Exit Impersonation</button>
        </div>

        <!-- Sidebar -->
        <aside :class="['sidebar', { collapsed }]">
            <!-- Logo -->
            <div class="sidebar-logo">
                <router-link to="/" class="logo-link">
                    <div class="logo-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"
                                stroke="#0f0f0f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <span v-show="!collapsed" class="logo-text">HireFlow<sup>™</sup></span>
                </router-link>
                <!-- Collapse toggle -->
                <button class="collapse-btn" @click="collapsed = !collapsed" :title="collapsed ? 'Expand' : 'Collapse'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline v-if="!collapsed" points="15 18 9 12 15 6"/>
                        <polyline v-else points="9 18 15 12 9 6"/>
                    </svg>
                </button>
            </div>

            <!-- Nav items -->
            <nav class="sidebar-nav">
                <router-link
                    v-for="item in navItems"
                    :key="item.href"
                    :to="item.href"
                    class="nav-item"
                    :class="{ active: isActive(item.href) }"
                    :title="collapsed ? item.label : ''"
                >
                    <span class="nav-icon" v-html="item.icon"></span>
                    <span v-show="!collapsed" class="nav-label">{{ item.label }}</span>
                </router-link>
            </nav>

            <!-- Bottom: user info + logout -->
            <div class="sidebar-footer">
                <div class="user-info" v-show="!collapsed">
                    <div class="user-avatar">{{ userInitials }}</div>
                    <div class="user-details">
                        <p class="user-name">{{ auth.user?.name }}</p>
                        <p class="user-role">{{ roleLabel }}</p>
                    </div>
                </div>
                <div v-show="collapsed" class="user-avatar collapsed-avatar" :title="auth.user?.name">
                    {{ userInitials }}
                </div>
                <button class="logout-btn" @click="handleLogout" :title="collapsed ? 'Logout' : ''">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span v-show="!collapsed">Logout</span>
                </button>
            </div>
        </aside>

        <!-- Main content area -->
        <div class="dashboard-content" :class="{ 'sidebar-collapsed': collapsed }">
            <!-- Top bar -->
            <header class="topbar">
                <div class="topbar-left">
                    <!-- Mobile hamburger -->
                    <button class="mobile-menu-btn" @click="mobileOpen = !mobileOpen">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>
                    <h1 class="page-title">{{ pageTitle }}</h1>
                </div>
                <div class="topbar-right">
                    <NotificationBell />
                    <span class="user-badge">{{ auth.user?.name }}</span>
                </div>
            </header>

            <!-- Page slot -->
            <main class="page-main">
                <router-view />
            </main>
        </div>

        <!-- Mobile overlay -->
        <div v-if="mobileOpen" class="mobile-overlay" @click="mobileOpen = false">
            <aside class="sidebar mobile-sidebar" @click.stop>
                <div class="sidebar-logo">
                    <router-link to="/" class="logo-link" @click="mobileOpen = false">
                        <div class="logo-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"
                                    stroke="#0f0f0f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="logo-text">HireFlow<sup>™</sup></span>
                    </router-link>
                </div>
                <nav class="sidebar-nav">
                    <router-link
                        v-for="item in navItems"
                        :key="item.href"
                        :to="item.href"
                        class="nav-item"
                        :class="{ active: isActive(item.href) }"
                        @click="mobileOpen = false"
                    >
                        <span class="nav-icon" v-html="item.icon"></span>
                        <span class="nav-label">{{ item.label }}</span>
                    </router-link>
                </nav>
                <div class="sidebar-footer">
                    <div class="user-info">
                        <div class="user-avatar">{{ userInitials }}</div>
                        <div class="user-details">
                            <p class="user-name">{{ auth.user?.name }}</p>
                            <p class="user-role">{{ roleLabel }}</p>
                        </div>
                    </div>
                    <button class="logout-btn" @click="handleLogout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Logout
                    </button>
                </div>
            </aside>
        </div>

    </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import NotificationBell from '@/components/NotificationBell.vue';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

const collapsed = ref(false);
const mobileOpen = ref(false);

// ─── Nav items per role ───────────────────────────────────────────────────────

const ICONS = {
    dashboard: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>`,
    jobs:      `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>`,
    apps:      `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>`,
    interviews:`<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>`,
    analytics: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>`,
    company:   `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>`,
    billing:   `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>`,
    companies: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>`,
    users:     `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    plans:     `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>`,
    audit:     `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>`,
    search:    `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>`,
    profile:   `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
};

const navItems = computed(() => {
    if (auth.isAdmin) return [
        { href: '/admin/dashboard',  label: 'Dashboard',  icon: ICONS.dashboard  },
        { href: '/admin/companies',  label: 'Companies',  icon: ICONS.companies  },
        { href: '/admin/candidates', label: 'Candidates', icon: ICONS.users      },
        { href: '/admin/jobs',       label: 'Jobs',       icon: ICONS.jobs       },
        { href: '/admin/plans',      label: 'Plans',      icon: ICONS.plans      },
        { href: '/admin/audit-log',  label: 'Audit Log',  icon: ICONS.audit      },
    ];
    if (auth.isManager) return [
        { href: '/manager/dashboard',    label: 'Dashboard',    icon: ICONS.dashboard  },
        { href: '/manager/jobs',         label: 'My Jobs',      icon: ICONS.jobs       },
        { href: '/manager/applications', label: 'Applications', icon: ICONS.apps       },
        { href: '/manager/interviews',   label: 'Interviews',   icon: ICONS.interviews },
        { href: '/manager/analytics',    label: 'Analytics',    icon: ICONS.analytics  },
        { href: '/manager/company',      label: 'Company',      icon: ICONS.company    },
        { href: '/manager/subscription', label: 'Subscription', icon: ICONS.billing    },
    ];
    // candidate
    return [
        { href: '/candidate/dashboard',    label: 'Dashboard',    icon: ICONS.dashboard },
        { href: '/jobs',                   label: 'Browse Jobs',  icon: ICONS.search    },
        { href: '/candidate/applications', label: 'Applications', icon: ICONS.apps      },
        { href: '/candidate/profile',      label: 'My Profile',   icon: ICONS.profile   },
    ];
});

// ─── Helpers ──────────────────────────────────────────────────────────────────

function isActive(href: string): boolean {
    return route.path === href || route.path.startsWith(href + '/');
}

const userInitials = computed(() => {
    const name = auth.user?.name ?? '';
    return name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
});

const roleLabel = computed(() => {
    if (auth.isAdmin) return 'Super Admin';
    if (auth.isManager) return auth.user?.company?.name ?? 'Manager';
    return 'Candidate';
});

const pageTitle = computed(() => {
    const matched = [...navItems.value].reverse().find(n => isActive(n.href));
    return matched?.label ?? 'Dashboard';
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
/* ─── Shell ──────────────────────────────────────────────────────────────── */
.dashboard-shell {
    display: flex;
    min-height: 100vh;
    background: #0f0f0f;
    color: #fff;
}

/* ─── Sidebar ────────────────────────────────────────────────────────────── */
.sidebar {
    width: 240px;
    min-height: 100vh;
    background: #0a0a0a;
    border-right: 1px solid #1e1e1e;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
    transition: width 0.25s ease;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow: hidden;
}

.sidebar.collapsed {
    width: 64px;
}

/* Logo row */
.sidebar-logo {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 16px 16px;
    border-bottom: 1px solid #1a1a1a;
    flex-shrink: 0;
}

.logo-link {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    overflow: hidden;
}

.logo-icon {
    width: 32px;
    height: 32px;
    min-width: 32px;
    background: #c8ff00;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-text {
    font-weight: 700;
    font-size: 17px;
    color: #fff;
    letter-spacing: -0.3px;
    white-space: nowrap;
}

.logo-text sup {
    font-size: 10px;
    color: #c8ff00;
}

.collapse-btn {
    background: none;
    border: none;
    color: #555;
    cursor: pointer;
    padding: 4px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: color 0.2s, background 0.2s;
}

.collapse-btn:hover {
    color: #fff;
    background: #1a1a1a;
}

/* Nav */
.sidebar-nav {
    flex: 1;
    padding: 12px 8px;
    display: flex;
    flex-direction: column;
    gap: 2px;
    overflow-y: auto;
    overflow-x: hidden;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 10px;
    text-decoration: none;
    color: #777;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.15s, color 0.15s;
    white-space: nowrap;
    overflow: hidden;
}

.nav-item:hover {
    background: #151515;
    color: #ccc;
}

.nav-item.active {
    background: rgba(200, 255, 0, 0.08);
    color: #c8ff00;
}

.nav-item.active .nav-icon {
    color: #c8ff00;
}

.nav-icon {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

.nav-label {
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Footer */
.sidebar-footer {
    border-top: 1px solid #1a1a1a;
    padding: 12px 8px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 8px;
    border-radius: 10px;
    background: #141414;
    overflow: hidden;
}

.user-avatar {
    width: 32px;
    height: 32px;
    min-width: 32px;
    border-radius: 8px;
    background: rgba(200, 255, 0, 0.12);
    color: #c8ff00;
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    letter-spacing: 0.5px;
}

.collapsed-avatar {
    margin: 0 auto;
    cursor: default;
}

.user-details {
    overflow: hidden;
}

.user-name {
    font-size: 13px;
    font-weight: 600;
    margin: 0;
    color: #e0e0e0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-role {
    font-size: 11px;
    color: #555;
    margin: 2px 0 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.logout-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 9px 12px;
    border-radius: 10px;
    background: none;
    border: 1px solid #1e1e1e;
    color: #555;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: border-color 0.2s, color 0.2s, background 0.2s;
}

.logout-btn:hover {
    border-color: rgba(239, 68, 68, 0.3);
    color: #f87171;
    background: rgba(239, 68, 68, 0.05);
}

/* ─── Main content ───────────────────────────────────────────────────────── */
.dashboard-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
}

/* Topbar */
.topbar {
    height: 60px;
    border-bottom: 1px solid #1e1e1e;
    background: #0f0f0f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    position: sticky;
    top: 0;
    z-index: 10;
    flex-shrink: 0;
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.page-title {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
    color: #fff;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 14px;
}

.user-badge {
    font-size: 13px;
    font-weight: 600;
    color: #c8ff00;
    padding: 6px 14px;
    border: 1px solid rgba(200, 255, 0, 0.25);
    border-radius: 9999px;
    white-space: nowrap;
}

.page-main {
    flex: 1;
    overflow-y: auto;
}

/* Mobile hamburger — hidden on desktop */
.mobile-menu-btn {
    display: none;
    background: none;
    border: none;
    color: #aaa;
    cursor: pointer;
    padding: 4px;
}

/* ─── Mobile ─────────────────────────────────────────────────────────────── */
@media (max-width: 768px) {
    .sidebar:not(.mobile-sidebar) {
        display: none;
    }

    .mobile-menu-btn {
        display: flex;
    }

    .mobile-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        z-index: 100;
        display: flex;
    }

    .mobile-sidebar {
        position: relative;
        width: 260px;
        height: 100%;
    }
}

/* ─── Impersonation banner ───────────────────────────────────────────────── */
.impersonation-bar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 200;
    background: #dc2626;
    color: #fff;
    text-align: center;
    padding: 8px 24px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
}

.impersonation-exit {
    background: #fff;
    color: #dc2626;
    border: none;
    padding: 4px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 700;
    font-size: 12px;
}
</style>
