<template>
    <div style="width:100%; max-width:420px;">
        <h1 style="font-size:28px; font-weight:800; text-align:center; margin:0 0 8px; letter-spacing:-0.5px;">Welcome back</h1>
        <p style="text-align:center; color:#555; font-size:14px; margin:0 0 36px;">Sign in to your HireFlow account</p>

        <form @submit.prevent="handleLogin" style="background:#141414; border:1px solid #1e1e1e; border-radius:20px; padding:32px;">
            <div v-if="error" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); color:#f87171; font-size:13px; padding:12px 16px; border-radius:10px; margin-bottom:20px;">
                {{ error }}
            </div>
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px;">Email</label>
                <input v-model="form.email" type="email" required placeholder="you@example.com" class="field" />
            </div>
            <div style="margin-bottom:28px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px;">Password</label>
                <input v-model="form.password" type="password" required placeholder="••••••••" class="field" />
            </div>
            <button type="submit" :disabled="loading" class="btn-submit">
                <span v-if="loading">Signing in...</span>
                <span v-else>Sign In →</span>
            </button>
        </form>
        <p style="text-align:center; color:#555; font-size:14px; margin-top:24px;">
            Don&apos;t have an account? <router-link to="/register" style="color:#c8ff00; text-decoration:none; font-weight:600;">Create one</router-link>
        </p>
    </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";
const auth = useAuthStore();
const router = useRouter();
const form = ref({ email: "", password: "" });
const loading = ref(false);
const error = ref("");
async function handleLogin() {
    error.value = "";
    loading.value = true;
    try {
        await auth.login(form.value.email, form.value.password);
        const returnUrl = localStorage.getItem('returnUrl');
        if (returnUrl) {
            localStorage.removeItem('returnUrl');
            router.push(returnUrl);
        } else if (auth.isManager) router.push("/manager/dashboard");
        else if (auth.isAdmin) router.push("/admin/dashboard");
        else router.push("/candidate/dashboard");
    } catch (e: any) {
        error.value = e?.response?.data?.message ?? "Invalid credentials.";
    } finally {
        loading.value = false;
    }
}
</script>

<style scoped>
.field { width:100%; background:#0f0f0f; border:1px solid #2a2a2a; color:#fff; font-size:14px; padding:12px 16px; border-radius:10px; outline:none; transition:border-color 0.2s; box-sizing:border-box; }
.field:focus { border-color:#c8ff00; }
.field::placeholder { color:#444; }
.btn-submit { width:100%; background:#c8ff00; color:#0f0f0f; font-size:15px; font-weight:700; padding:14px; border-radius:10px; border:none; cursor:pointer; transition:background 0.2s; }
.btn-submit:hover:not(:disabled) { background:#b8eb00; }
.btn-submit:disabled { opacity:0.6; cursor:not-allowed; }
</style>
