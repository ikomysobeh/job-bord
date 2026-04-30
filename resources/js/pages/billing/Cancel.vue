<template>
    <div style="min-height:100vh; background:#0a0a0a; display:flex; align-items:center; justify-content:center; padding:24px;">
        <div style="max-width:480px; width:100%; text-align:center;">
            <div style="width:72px; height:72px; background:rgba(255,80,80,0.08); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 24px;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </div>
            <h1 style="font-size:28px; font-weight:800; color:#fff; margin:0 0 12px;">Payment Cancelled</h1>
            <p style="font-size:15px; color:#777; margin:0 0 32px; line-height:1.6;">
                No charge was made. You can go back and choose a plan whenever you're ready.
            </p>
            <div style="display:flex; flex-direction:column; gap:12px; align-items:center;">
                <router-link to="/plans" style="display:block; width:100%; max-width:280px; background:#c8ff00; color:#0f0f0f; font-weight:700; font-size:15px; padding:14px; border-radius:12px; text-decoration:none; text-align:center;">
                    View Plans
                </router-link>
                <router-link to="/manager/dashboard" style="display:block; font-size:13px; color:#555; text-decoration:none;">
                    Back to Dashboard
                </router-link>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
// This page is the Stripe cancel_url redirect target.
</script>
