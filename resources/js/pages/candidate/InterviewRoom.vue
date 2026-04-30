<template>
  <div class="min-h-screen bg-[#0f0f0f]">
    <div v-if="loading" class="flex items-center justify-center h-screen text-gray-500">Loading room…</div>

    <template v-else-if="room">
      <!-- Lobby -->
      <template v-if="phase === 'lobby'">
        <InterviewLobby
          :connected="reverbConnected"
          :participants="participants"
          :can-join="reverbConnected"
          :scheduled-at="room.scheduled_at"
          @join="startCall"
        />
      </template>

      <!-- Video Room -->
      <div v-else class="flex flex-col h-screen">
        <div class="flex-1 p-4">
          <VideoRoom
            :local-stream="localStream"
            :remote-stream="remoteStream"
            :connected="rtcConnected"
            remote-initial="?"
            @hangup="hangup"
          />
        </div>
      </div>
    </template>

    <div v-else class="flex items-center justify-center h-screen text-red-400">Room not found.</div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/lib/api';
import { useAuthStore } from '@/stores/auth';
import { useReverb } from '@/composables/useReverb';
import { useWebRTC } from '@/composables/useWebRTC';
import InterviewLobby from '@/components/InterviewLobby.vue';
import VideoRoom from '@/components/VideoRoom.vue';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const roomId = route.params.roomId as string;

const room = ref<any>(null);
const loading = ref(true);
const phase = ref<'lobby' | 'call'>('lobby');
const reverbConnected = ref(false);
const participants = ref<Array<{ id: number; name: string; connected: boolean }>>([]); 

const { subscribe, subscribePresence, leave } = useReverb();
const { localStream, remoteStream, connected: rtcConnected, startLocalMedia, call, handleSignal, hangup: rtcHangup } = useWebRTC(roomId, auth.user?.id);

onMounted(async () => {
    try {
        const { data } = await api.get(`/candidate/interviews/${roomId}/join`);
        room.value = data.room ?? data;
    } catch {
        room.value = null;
    } finally {
        loading.value = false;
    }

    if (!room.value) return;

    const channelName = room.value.channel_name as string;

    // Presence for participants
    subscribePresence(`presence-${channelName}`, {
        here: (members) => {
            participants.value = members.map((m: any) => ({ id: m.id, name: m.name, connected: true }));
            reverbConnected.value = true;
        },
        joining: (m) => {
            participants.value.push({ id: m.id, name: m.name, connected: true });
            reverbConnected.value = true;
        },
        leaving: (m) => {
            participants.value = participants.value.filter((p) => p.id !== m.id);
            reverbConnected.value = participants.value.length > 1;
        },
    });

    // WebRTC signals
    subscribe(channelName, 'webrtc.signal', async ({ from_user_id, type, payload }: any) => {
        await handleSignal(type, payload, from_user_id);
    });
});

onUnmounted(() => {
    if (room.value) {
        leave(`presence-${room.value.channel_name}`);
        leave(room.value.channel_name);
    }
});

async function startCall() {
    phase.value = 'call';
    // Candidate is the CALLEE — only start local media and wait.
    // The manager (caller) will send the WebRTC offer.
    // handleSignal() will automatically create the answer when offer arrives.
    await startLocalMedia();
}

function hangup() {
    rtcHangup();
    router.push({ name: 'candidate.applications' });
}
</script>
