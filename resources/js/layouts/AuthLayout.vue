<template>
    <div style="min-height:100vh; background:#0f0f0f; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:24px;">
        <router-link to="/" style="display:flex; align-items:center; gap:10px; text-decoration:none; margin-bottom:40px;">
            <div style="width:36px; height:36px; background:#c8ff00; border-radius:9px; display:flex; align-items:center; justify-content:center;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#0f0f0f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span style="font-weight:700; font-size:20px; color:#fff; letter-spacing:-0.3px;">HireFlow</span>
        </router-link>
        <router-view />
    </div>
</template>
