<template>
    <div style="width:100%; max-width:480px;">
        <h1 style="font-size:28px; font-weight:800; text-align:center; margin:0 0 8px; letter-spacing:-0.5px;">Create account</h1>
        <p style="text-align:center; color:#555; font-size:14px; margin:0 0 36px;">Join HireFlow and find your next opportunity</p>

        <form @submit.prevent="handleRegister" style="background:#141414; border:1px solid #1e1e1e; border-radius:20px; padding:32px;">
            <div v-if="error" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); color:#f87171; font-size:13px; padding:12px 16px; border-radius:10px; margin-bottom:20px;">{{ error }}</div>

            <!-- Account Type Toggle -->
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:10px;">I am a...</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    <button type="button" @click="form.account_type='candidate'" :style="form.account_type==='candidate' ? activeTab : inactiveTab">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Job Seeker
                    </button>
                    <button type="button" @click="form.account_type='manager'" :style="form.account_type==='manager' ? activeTab : inactiveTab">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                        Employer
                    </button>
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px;">Full Name</label>
                <input v-model="form.name" type="text" required placeholder="John Doe" class="field" />
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px;">Email</label>
                <input v-model="form.email" type="email" required placeholder="you@example.com" class="field" />
            </div>
            <div v-if="form.account_type === 'manager'" style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px;">Company Name</label>
                <input v-model="form.company_name" type="text" required placeholder="Acme Inc." class="field" />
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px;">Password</label>
                <input v-model="form.password" type="password" required placeholder="Min. 8 characters" class="field" />
            </div>
            <div style="margin-bottom:28px;">
                <label style="display:block; font-size:13px; font-weight:500; color:#aaa; margin-bottom:8px;">Confirm Password</label>
                <input v-model="form.password_confirmation" type="password" required placeholder="••••••••" class="field" />
            </div>
            <button type="submit" :disabled="loading" class="btn-submit">
                <span v-if="loading">Creating account...</span>
                <span v-else>Create Account →</span>
            </button>
        </form>
        <p style="text-align:center; color:#555; font-size:14px; margin-top:24px;">
            Already have an account? <router-link to="/login" style="color:#c8ff00; text-decoration:none; font-weight:600;">Sign in</router-link>
        </p>
    </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";
const auth = useAuthStore();
const router = useRouter();
const form = ref({ name:"", email:"", password:"", password_confirmation:"", account_type: "candidate" as "candidate"|"manager", company_name:"" });
const loading = ref(false);
const error = ref("");

const activeTab = "display:flex; align-items:center; justify-content:center; gap:8px; background:#c8ff00; color:#0f0f0f; font-size:13px; font-weight:700; padding:12px; border-radius:10px; border:none; cursor:pointer;";
const inactiveTab = "display:flex; align-items:center; justify-content:center; gap:8px; background:#1a1a1a; color:#888; font-size:13px; font-weight:500; padding:12px; border-radius:10px; border:1px solid #2a2a2a; cursor:pointer;";

async function handleRegister() {
    error.value = "";
    if (form.value.password !== form.value.password_confirmation) { error.value = "Passwords do not match."; return; }
    loading.value = true;
    try {
        await auth.register({ ...form.value });
        if (auth.isManager) router.push("/manager/dashboard");
        else router.push("/candidate/dashboard");
    } catch (e: any) {
        const errs = e?.response?.data?.errors;
        if (errs) { error.value = Object.values(errs).flat().join(" "); }
        else { error.value = e?.response?.data?.message ?? "Registration failed."; }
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
