<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import {
    BarChart2,
    Briefcase,
    Building2,
    ClipboardList,
    CreditCard,
    FileText,
    FolderGit2,
    LayoutGrid,
    Search,
    UserCircle,
    Users,
    Video,
} from 'lucide-vue-next';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useAuthStore } from '@/stores/auth';
import type { NavItem } from '@/types';

const auth = useAuthStore();

const mainNavItems = computed<NavItem[]>(() => {
    if (auth.isAdmin) {
        return [
            { title: 'Dashboard',  href: '/admin/dashboard',   icon: LayoutGrid },
            { title: 'Companies',  href: '/admin/companies',   icon: Building2 },
            { title: 'Candidates', href: '/admin/candidates',  icon: Users },
            { title: 'Jobs',       href: '/admin/jobs',        icon: Briefcase },
            { title: 'Plans',      href: '/admin/plans',       icon: CreditCard },
            { title: 'Audit Log',  href: '/admin/audit-log',   icon: FileText },
        ];
    }
    if (auth.isManager) {
        return [
            { title: 'Dashboard',    href: '/manager/dashboard',    icon: LayoutGrid },
            { title: 'My Jobs',      href: '/manager/jobs',         icon: Briefcase },
            { title: 'Applications', href: '/manager/applications', icon: ClipboardList },
            { title: 'Interviews',   href: '/manager/interviews',   icon: Video },
            { title: 'Analytics',    href: '/manager/analytics',    icon: BarChart2 },
            { title: 'Company',      href: '/manager/company',      icon: Building2 },
            { title: 'Subscription', href: '/manager/subscription', icon: CreditCard },
        ];
    }
    if (auth.isCandidate) {
        return [
            { title: 'Dashboard',    href: '/candidate/dashboard',    icon: LayoutGrid },
            { title: 'Browse Jobs',  href: '/jobs',                   icon: Search },
            { title: 'Applications', href: '/candidate/applications', icon: ClipboardList },
            { title: 'My Profile',   href: '/candidate/profile',      icon: UserCircle },
        ];
    }
    return [
        { title: 'Dashboard', href: '/', icon: LayoutGrid },
    ];
});

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link href="/">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
