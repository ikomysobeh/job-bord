<template>
    <div style="min-height:100vh; background:#0a0a0a; display:flex; align-items:center; justify-content:center; padding:24px;">
        <div style="max-width:480px; width:100%; text-align:center;">
            <div style="width:72px; height:72px; background:rgba(200,255,0,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 24px;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#c8ff00" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <h1 style="font-size:28px; font-weight:800; color:#fff; margin:0 0 12px;">Payment Successful!</h1>
            <p style="font-size:15px; color:#777; margin:0 0 32px; line-height:1.6;">
                Your subscription is now active. You can start posting jobs and accessing all your plan features.
            </p>
            <div style="display:flex; flex-direction:column; gap:12px; align-items:center;">
                <router-link to="/manager/dashboard" style="display:block; width:100%; max-width:280px; background:#c8ff00; color:#0f0f0f; font-weight:700; font-size:15px; padding:14px; border-radius:12px; text-decoration:none; text-align:center;">
                    Go to Dashboard
                </router-link>
                <router-link to="/manager/subscription" style="display:block; font-size:13px; color:#555; text-decoration:none;">
                    View subscription details
                </router-link>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
// This page is the Stripe success_url redirect target.
// The session_id query param is available via route.query.session_id if needed.
</script>
