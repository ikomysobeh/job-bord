<template>
  <div class="relative">
    <!-- Bell icon -->
    <button
      class="relative p-2 text-gray-400 hover:text-[#c8ff00] transition-colors"
      @click="togglePanel"
      aria-label="Notifications"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002
             6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388
             6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3
             0 11-6 0v-1m6 0H9"
        />
      </svg>
      <span
        v-if="unreadCount > 0"
        class="absolute top-1 right-1 flex items-center justify-center
               w-4 h-4 text-[10px] font-bold text-black bg-[#c8ff00] rounded-full"
      >
        {{ unreadCount > 9 ? '9+' : unreadCount }}
      </span>
    </button>

    <!-- Dropdown panel -->
    <Transition name="fade">
      <div
        v-if="open"
        class="absolute right-0 mt-2 w-80 bg-[#141414] border border-[#1e1e1e] rounded-xl
               shadow-2xl z-50 overflow-hidden"
      >
        <div class="flex items-center justify-between px-4 py-3 border-b border-[#1e1e1e]">
          <span class="text-sm font-semibold text-white">Notifications</span>
          <button
            v-if="unreadCount > 0"
            class="text-xs text-[#c8ff00] hover:underline"
            @click="handleMarkAllRead"
          >
            Mark all read
          </button>
        </div>

        <div class="max-h-96 overflow-y-auto divide-y divide-[#1e1e1e]">
          <p v-if="!notifications.length" class="px-4 py-6 text-center text-sm text-gray-500">
            No notifications
          </p>

          <div
            v-for="n in notifications"
            :key="n.id"
            class="flex items-start gap-3 px-4 py-3 hover:bg-[#1e1e1e] transition-colors cursor-pointer"
            :class="{ 'opacity-60': n.read_at }"
            @click="handleMarkRead(n.id)"
          >
            <div
              class="mt-0.5 w-2 h-2 rounded-full flex-shrink-0"
              :class="n.read_at ? 'bg-gray-600' : 'bg-[#c8ff00]'"
            />
            <div class="flex-1 min-w-0">
              <p class="text-sm text-white leading-snug">{{ n.data.message ?? n.type }}</p>
              <p class="text-xs text-gray-500 mt-0.5">{{ timeAgo(n.created_at) }}</p>
            </div>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Overlay to close -->
    <div v-if="open" class="fixed inset-0 z-40" @click="open = false" />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { useNotificationsStore } from '@/stores/notifications';
import { storeToRefs } from 'pinia';

const store = useNotificationsStore();
const { notifications, unreadCount } = storeToRefs(store);
const open = ref(false);

let pollTimer: ReturnType<typeof setInterval> | null = null;

onMounted(() => {
    store.fetchNotifications();
    // Refresh every 30 s so new notifications appear without a page reload
    pollTimer = setInterval(() => store.fetchNotifications(), 30_000);
});

onUnmounted(() => {
    if (pollTimer !== null) clearInterval(pollTimer);
});

function togglePanel() {
    open.value = !open.value;
    if (open.value) store.fetchNotifications();
}

async function handleMarkRead(id: string) {
    await store.markRead(id);
}

async function handleMarkAllRead() {
    await store.markAllRead();
}

function timeAgo(dateStr: string): string {
    const diff = Date.now() - new Date(dateStr).getTime();
    const minutes = Math.floor(diff / 60000);
    if (minutes < 1) return 'Just now';
    if (minutes < 60) return `${minutes}m ago`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours}h ago`;
    return `${Math.floor(hours / 24)}d ago`;
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.15s ease, transform 0.15s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}
</style>
