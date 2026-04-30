/**
 * useReverb — wraps Laravel Echo / Reverb WebSocket subscriptions.
 *
 * Usage:
 *   const { subscribe, leave } = useReverb();
 *   subscribe('interview.abc123', 'webrtc.signal', handler);
 */
import { onUnmounted } from 'vue';

declare global {
    interface Window {
        Echo?: any;
    }
}

export function useReverb() {
    const channels: Map<string, any> = new Map();

    function privateChannel(channelName: string) {
        if (!window.Echo) {
            console.warn('[Reverb] ❌ Laravel Echo not initialized.');
            return null;
        }
        if (!channels.has(channelName)) {
            console.log(`[Reverb] 🔒 Subscribing to PRIVATE channel: private-${channelName}`);
            const ch = window.Echo.private(channelName);
            ch.subscribed(() => console.log(`[Reverb] ✅ PRIVATE channel ready: private-${channelName}`));
            ch.error((err: any) => console.error(`[Reverb] ❌ PRIVATE channel error: private-${channelName}`, err));
            channels.set(channelName, ch);
        }
        return channels.get(channelName)!;
    }

    function presenceChannel(channelName: string) {
        if (!window.Echo) return null;
        if (!channels.has(channelName)) {
            console.log(`[Reverb] 👥 Subscribing to PRESENCE channel: ${channelName}`);
            const ch = window.Echo.join(channelName);
            ch.error((err: any) => console.error(`[Reverb] ❌ PRESENCE channel error: ${channelName}`, err));
            channels.set(channelName, ch);
        }
        return channels.get(channelName)!;
    }

    function subscribe(channelName: string, event: string, handler: (data: any) => void) {
        console.log(`[Reverb] 👂 Listening for ".${event}" on private-${channelName}`);
        const ch = privateChannel(channelName);
        ch?.listen('.' + event, (data: any) => {
            console.log(`[Reverb] 📨 Received ".${event}" on private-${channelName}:`, data);
            handler(data);
        });
    }

    function subscribePresence(
        channelName: string,
        {
            here,
            joining,
            leaving,
            listen,
        }: {
            here?: (members: any[]) => void;
            joining?: (member: any) => void;
            leaving?: (member: any) => void;
            listen?: Record<string, (data: any) => void>;
        }
    ) {
        const ch = presenceChannel(channelName);
        if (!ch) return;
        if (here) ch.here((members: any[]) => {
            console.log(`[Reverb] 👥 Presence HERE on ${channelName}:`, members.map((m: any) => m.name));
            here(members);
        });
        if (joining) ch.joining((m: any) => {
            console.log(`[Reverb] ➕ Presence JOIN on ${channelName}:`, m.name);
            joining(m);
        });
        if (leaving) ch.leaving((m: any) => {
            console.log(`[Reverb] ➖ Presence LEAVE on ${channelName}:`, m.name);
            leaving(m);
        });
        if (listen) {
            Object.entries(listen).forEach(([event, handler]) => {
                ch.listen('.' + event, handler);
            });
        }
    }

    function leave(channelName: string) {
        if (window.Echo && channels.has(channelName)) {
            window.Echo.leave(channelName);
            channels.delete(channelName);
        }
    }

    // Auto-cleanup when the component is unmounted
    onUnmounted(() => {
        channels.forEach((_, name) => leave(name));
    });

    return { subscribe, subscribePresence, leave, privateChannel, presenceChannel };
}
