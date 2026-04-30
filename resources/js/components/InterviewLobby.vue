<template>
  <div class="min-h-screen bg-[#0f0f0f] flex items-center justify-center p-4">
    <div class="w-full max-w-md text-center">
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-2xl p-8">
        <!-- Status indicator -->
        <div class="flex items-center justify-center gap-3 mb-6">
          <span
            class="w-3 h-3 rounded-full animate-pulse"
            :class="connected ? 'bg-[#c8ff00]' : 'bg-yellow-400'"
          />
          <span class="text-white font-medium">{{ statusLabel }}</span>
        </div>

        <!-- Participants -->
        <div class="flex justify-center gap-8 mb-6">
          <div
            v-for="p in participants"
            :key="p.id"
            class="flex flex-col items-center gap-2"
          >
            <div
              class="w-12 h-12 rounded-full bg-[#1e1e1e] border-2
                     flex items-center justify-center text-lg font-bold"
              :class="p.connected ? 'border-[#c8ff00] text-[#c8ff00]' : 'border-gray-600 text-gray-400'"
            >
              {{ p.name[0]?.toUpperCase() }}
            </div>
            <span class="text-xs text-gray-400">{{ p.name }}</span>
          </div>
        </div>

        <!-- CTA button -->
        <button
          v-if="canJoin"
          class="w-full py-3 rounded-xl bg-[#c8ff00] text-black font-bold hover:bg-[#b8ef00] transition-colors"
          @click="$emit('join')"
        >
          Join Interview
        </button>

        <p v-else class="text-sm text-gray-500">Waiting for the other participant…</p>

        <p v-if="scheduledAt" class="mt-4 text-xs text-gray-500">
          Scheduled: {{ formatDate(scheduledAt) }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
const props = defineProps<{
    connected: boolean;
    participants: Array<{ id: number; name: string; connected: boolean }>;
    canJoin: boolean;
    scheduledAt?: string | null;
}>();

defineEmits<{ join: [] }>();

const statusLabel = computed(() =>
    props.connected ? 'Connected — ready to join' : 'Waiting for connection…');

function formatDate(iso: string) {
    return new Date(iso).toLocaleString();
}
</script>

<script lang="ts">
// Allow the template to use statusLabel without the prop arg
export default { name: 'InterviewLobby' };
</script>
