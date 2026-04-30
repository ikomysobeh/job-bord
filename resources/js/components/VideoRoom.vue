<template>
  <div class="relative w-full h-full bg-black overflow-hidden rounded-xl">
    <!-- Remote video (large) -->
    <video
      ref="remoteVideoEl"
      class="w-full h-full object-cover"
      autoplay
      playsinline
    />

    <!-- Remote placeholder when no stream -->
    <div
      v-if="!hasRemoteStream"
      class="absolute inset-0 flex flex-col items-center justify-center bg-[#141414]"
    >
      <div class="w-20 h-20 rounded-full bg-[#1e1e1e] flex items-center justify-center text-3xl font-bold text-gray-400 mb-3">
        {{ remoteInitial }}
      </div>
      <p class="text-gray-500 text-sm">Waiting for other participant…</p>
    </div>

    <!-- Local video (PiP) -->
    <div class="absolute bottom-4 right-4 w-32 h-24 rounded-xl overflow-hidden border-2 border-[#c8ff00] shadow-lg">
      <video
        ref="localVideoEl"
        class="w-full h-full object-cover scale-x-[-1]"
        autoplay
        playsinline
        muted
      />
    </div>

    <!-- Controls bar -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-4">
      <!-- Mic toggle -->
      <button
        class="w-12 h-12 rounded-full flex items-center justify-center transition-colors"
        :class="micOn ? 'bg-[#1e1e1e] hover:bg-[#2e2e2e] text-white' : 'bg-red-500 text-white'"
        @click="toggleMic"
        title="Toggle microphone"
      >
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
          <path v-if="micOn" d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3zm-1 19.93V23h2v-2.07A9 9 0 0 0 21 12h-2a7 7 0 0 1-14 0H3a9 9 0 0 0 8 8.93z"/>
          <path v-else d="M19 11h-1.7c0 .74-.16 1.43-.43 2.05l1.23 1.23c.56-.98.9-2.09.9-3.28zm-4.02.17c0-.06.02-.11.02-.17V4c0-1.66-1.34-3-3-3S9 2.34 9 4v.18l5.98 5.98zM4.27 3 3 4.27l6.01 6.01V11c0 1.66 1.33 3 2.99 3 .22 0 .44-.03.65-.08l1.66 1.66c-.71.33-1.5.52-2.31.52-2.76 0-5.3-2.1-5.3-5.1H5c0 3.41 2.72 6.23 6 6.72V21h2v-3.28c.91-.13 1.77-.45 2.54-.9L19.73 21 21 19.73 4.27 3z"/>
        </svg>
      </button>

      <!-- Camera toggle -->
      <button
        class="w-12 h-12 rounded-full flex items-center justify-center transition-colors"
        :class="cameraOn ? 'bg-[#1e1e1e] hover:bg-[#2e2e2e] text-white' : 'bg-red-500 text-white'"
        @click="toggleCamera"
        title="Toggle camera"
      >
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
          <path v-if="cameraOn" d="M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z"/>
          <path v-else d="M21 6.5l-4 4V7c0-.55-.45-1-1-1H9.82L21 17.18V6.5zM3.27 2 2 3.27 4.73 6H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.21 0 .39-.08.54-.18L19.73 21 21 19.73 3.27 2z"/>
        </svg>
      </button>

      <!-- Hang up -->
      <button
        class="w-14 h-14 rounded-full bg-red-600 hover:bg-red-700 flex items-center justify-center text-white transition-colors"
        @click="$emit('hangup')"
        title="End call"
      >
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
          <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
      </button>
    </div>

    <!-- Connection status badge -->
    <div class="absolute top-4 left-4 flex items-center gap-2 bg-black/60 px-3 py-1.5 rounded-full">
      <span class="w-2 h-2 rounded-full" :class="connected ? 'bg-[#c8ff00]' : 'bg-yellow-400 animate-pulse'" />
      <span class="text-xs text-white">{{ connected ? 'Connected' : 'Connecting…' }}</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';

const props = defineProps<{
    localStream: MediaStream | null;
    remoteStream: MediaStream | null;
    connected: boolean;
    remoteInitial?: string;
}>();

defineEmits<{ hangup: [] }>();

const localVideoEl = ref<HTMLVideoElement | null>(null);
const remoteVideoEl = ref<HTMLVideoElement | null>(null);
const micOn = ref(true);
const cameraOn = ref(true);
const hasRemoteStream = ref(false);

watch(
    () => props.localStream,
    (stream) => {
        if (localVideoEl.value && stream) localVideoEl.value.srcObject = stream;
    },
    { immediate: true }
);

watch(
    () => props.remoteStream,
    (stream) => {
        hasRemoteStream.value = !!stream;
        if (remoteVideoEl.value && stream) remoteVideoEl.value.srcObject = stream;
    },
    { immediate: true }
);

function toggleMic() {
    micOn.value = !micOn.value;
    props.localStream?.getAudioTracks().forEach((t) => (t.enabled = micOn.value));
}

function toggleCamera() {
    cameraOn.value = !cameraOn.value;
    props.localStream?.getVideoTracks().forEach((t) => (t.enabled = cameraOn.value));
}
</script>
