import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '@/lib/api';

export interface AppNotification {
    id: string;
    type: string;
    data: Record<string, unknown>;
    read_at: string | null;
    created_at: string;
}

export const useNotificationsStore = defineStore('notifications', () => {
    const notifications = ref<AppNotification[]>([]);
    const loading = ref(false);

    const unreadCount = computed(
        () => notifications.value.filter((n) => n.read_at === null).length
    );

    async function fetchNotifications(unreadOnly = false) {
        loading.value = true;
        try {
            const { data } = await api.get('/notifications', {
                params: unreadOnly ? { unread_only: 1 } : {},
            });
            notifications.value = data.data ?? data;
        } finally {
            loading.value = false;
        }
    }

    async function markRead(id: string) {
        await api.post(`/notifications/${id}/read`);
        const n = notifications.value.find((n) => n.id === id);
        if (n) n.read_at = new Date().toISOString();
    }

    async function markAllRead() {
        await api.post('/notifications/read-all');
        notifications.value.forEach((n) => {
            n.read_at = n.read_at ?? new Date().toISOString();
        });
    }

    function addNotification(notification: AppNotification) {
        notifications.value.unshift(notification);
    }

    return { notifications, loading, unreadCount, fetchNotifications, markRead, markAllRead, addNotification };
});
