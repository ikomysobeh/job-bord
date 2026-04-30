import { createPinia } from 'pinia';
import { createApp } from 'vue';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import App from './App.vue';
import router from './router';

// Initialize Laravel Echo with Reverb driver
(window as any).Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST ?? 'localhost',
    wsPort: Number(import.meta.env.VITE_REVERB_PORT ?? 6001),
    wssPort: Number(import.meta.env.VITE_REVERB_PORT ?? 6001),
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https',
    enabledTransports: ['ws', 'wss'],
    // Custom authorizer: reads Bearer token from localStorage at subscription time
    // (not at Echo init time), so it always uses the current logged-in user's token.
    authorizer: (channel: { name: string }) => ({
        authorize(socketId: string, callback: (error: boolean, data: unknown) => void) {
            const token = localStorage.getItem('auth_token') ?? '';
            fetch('/api/broadcasting/auth', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    Authorization: `Bearer ${token}`,
                },
                body: JSON.stringify({ socket_id: socketId, channel_name: channel.name }),
            })
                .then((r) => r.json())
                .then((data) => callback(false, data))
                .catch((err) => callback(true, err));
        },
    }),
});

const pinia = createPinia();

createApp(App)
    .use(pinia)
    .use(router)
    .mount('#app');
