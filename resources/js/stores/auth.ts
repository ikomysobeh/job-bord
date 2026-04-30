import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '@/lib/api';
import { useTenantStore } from '@/stores/tenant';

export interface User {
    id: number;
    name: string;
    email: string;
    account_type: 'candidate' | 'manager' | 'super_admin';
    company_id: number | null;
    roles: string[];
    company?: {
        id: number;
        name: string;
        status: string;
    };
}

export const useAuthStore = defineStore('auth', () => {
    const user = ref<User | null>(null);
    const token = ref<string | null>(localStorage.getItem('auth_token'));

    const isAuthenticated = computed(() => !!token.value && !!user.value);
    const isManager = computed(() => user.value?.account_type === 'manager');
    const isCandidate = computed(() => user.value?.account_type === 'candidate');
    const isAdmin = computed(() => user.value?.account_type === 'super_admin');

    function setToken(t: string) {
        token.value = t;
        localStorage.setItem('auth_token', t);
    }

    function clearToken() {
        token.value = null;
        user.value = null;
        localStorage.removeItem('auth_token');
    }

    async function fetchUser() {
        const { data } = await api.get('/auth/me');
        user.value = data.data ?? data;
        if (user.value?.company) {
            const tenantStore = useTenantStore();
            tenantStore.setTenant(user.value.company as any);
        }
    }

    async function login(email: string, password: string) {
        const { data } = await api.post('/auth/login', { email, password });
        setToken(data.token);
        user.value = data.user ?? data.data;
    }

    async function register(payload: {
        name: string;
        email: string;
        password: string;
        password_confirmation: string;
        account_type: 'candidate' | 'manager';
        company_name?: string;
    }) {
        const { data } = await api.post('/auth/register', payload);
        setToken(data.token);
        user.value = data.user ?? data.data;
    }

    async function logout() {
        await api.post('/auth/logout').catch(() => {});
        clearToken();
    }

    return { user, token, isAuthenticated, isManager, isCandidate, isAdmin, setToken, clearToken, fetchUser, login, register, logout };
});
