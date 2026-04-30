<template>
  <div class="max-w-4xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-2xl font-bold text-white">Interviews</h1>
      <div class="flex gap-3">
        <button
          class="px-4 py-2 border border-[#1e1e1e] text-gray-300 rounded-lg text-sm hover:border-[#c8ff00] transition-colors"
          @click="scheduleModal = true"
        >+ Schedule</button>
        <button
          class="px-4 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg text-sm hover:bg-[#b8ef00] transition-colors"
          @click="instantModal = true"
        >Start Instant</button>
      </div>
    </div>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <div v-else-if="!rooms.length" class="text-center py-20 text-gray-500">No interviews yet.</div>

    <div v-else class="space-y-4">
      <div
        v-for="room in rooms"
        :key="room.id"
        class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-5 flex items-center justify-between gap-4"
      >
        <div>
          <p class="text-white font-medium">{{ candidateName(room) }}</p>
          <p class="text-gray-400 text-sm mt-0.5">
            {{ room.type === 'instant' ? 'Instant' : 'Scheduled' }}
            <span v-if="room.scheduled_at"> · {{ formatDate(room.scheduled_at) }}</span>
          </p>
        </div>
        <div class="flex items-center gap-3">
          <span
            class="px-2 py-0.5 text-xs rounded-full capitalize"
            :class="roomStatusClass(room.status)"
          >{{ room.status }}</span>
          <router-link
            v-if="room.status !== 'ended'"
            :to="{ name: 'manager.interview.room', params: { roomId: room.id } }"
            class="px-4 py-1.5 bg-[#c8ff00] text-black font-semibold rounded-lg text-sm hover:bg-[#b8ef00] transition-colors"
          >Join</router-link>
        </div>
      </div>
    </div>

    <!-- Schedule Modal -->
    <div v-if="scheduleModal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-2xl p-6 w-full max-w-md">
        <h2 class="text-lg font-bold text-white mb-4">Schedule Interview</h2>
        <div class="space-y-4">
          <div>
            <label class="text-sm text-gray-400 block mb-1">Application ID</label>
            <input v-model="scheduleForm.application_id" type="number" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#c8ff00]" />
          </div>
          <div>
            <label class="text-sm text-gray-400 block mb-1">Date & Time</label>
            <input v-model="scheduleForm.scheduled_at" type="datetime-local" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#c8ff00]" />
          </div>
          <div>
            <label class="text-sm text-gray-400 block mb-1">Notes (optional)</label>
            <textarea v-model="scheduleForm.notes" rows="2" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#c8ff00] resize-none" />
          </div>
        </div>
        <div class="flex gap-3 mt-6">
          <button class="flex-1 py-2 border border-[#1e1e1e] rounded-lg text-gray-300 hover:border-gray-500" @click="scheduleModal = false">Cancel</button>
          <button
            class="flex-1 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg hover:bg-[#b8ef00] transition-colors disabled:opacity-50"
            :disabled="scheduling"
            @click="schedule"
          >{{ scheduling ? 'Scheduling…' : 'Schedule' }}</button>
        </div>
        <p v-if="scheduleError" class="mt-3 text-red-400 text-sm">{{ scheduleError }}</p>
      </div>
    </div>

    <!-- Instant Interview Modal -->
    <div v-if="instantModal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-2xl p-6 w-full max-w-md">
        <h2 class="text-lg font-bold text-white mb-4">Start Instant Interview</h2>
        <div>
          <label class="text-sm text-gray-400 block mb-1">Application ID</label>
          <input v-model="instantForm.application_id" type="number" placeholder="Enter the application ID" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#c8ff00]" />
          <p class="text-xs text-gray-500 mt-1">Find the ID in the application detail page URL.</p>
        </div>
        <div class="flex gap-3 mt-6">
          <button class="flex-1 py-2 border border-[#1e1e1e] rounded-lg text-gray-300 hover:border-gray-500" @click="instantModal = false">Cancel</button>
          <button
            class="flex-1 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg hover:bg-[#b8ef00] transition-colors disabled:opacity-50"
            :disabled="instanting || !instantForm.application_id"
            @click="startInstant"
          >{{ instanting ? 'Starting…' : 'Start Now' }}</button>
        </div>
        <p v-if="instantError" class="mt-3 text-red-400 text-sm">{{ instantError }}</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import api from '@/lib/api';

const rooms = ref<any[]>([]);
const loading = ref(true);

// Schedule modal
const scheduleModal = ref(false);
const scheduling = ref(false);
const scheduleError = ref('');
const scheduleForm = reactive({ application_id: '', scheduled_at: '', notes: '' });

// Instant modal
const instantModal = ref(false);
const instantForm = reactive({ application_id: '' });
const instanting = ref(false);
const instantError = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get('/manager/interviews');
        rooms.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

async function schedule() {
    scheduling.value = true;
    scheduleError.value = '';
    try {
        const { data } = await api.post('/manager/interviews/schedule', scheduleForm);
        rooms.value.unshift(data);
        scheduleModal.value = false;
        Object.assign(scheduleForm, { application_id: '', scheduled_at: '', notes: '' });
    } catch (e: any) {
        scheduleError.value = e.response?.data?.message ?? 'Failed.';
    } finally {
        scheduling.value = false;
    }
}

async function startInstant() {
    instanting.value = true;
    instantError.value = '';
    try {
        const { data } = await api.post('/manager/interviews/instant', { application_id: instantForm.application_id });
        rooms.value.unshift(data);
        instantModal.value = false;
        instantForm.application_id = '';
    } catch (e: any) {
        instantError.value = e.response?.data?.message ?? 'Failed to start instant interview.';
    } finally {
        instanting.value = false;
    }
}

function candidateName(room: any) {
    return room.application?.candidate?.name ?? room.application?.name ?? 'Candidate';
}

function roomStatusClass(status: string) {
    const map: Record<string, string> = {
        pending: 'bg-yellow-500/10 text-yellow-400',
        active: 'bg-[#c8ff00]/10 text-[#c8ff00]',
        ended: 'bg-gray-500/10 text-gray-400',
    };
    return map[status] ?? 'bg-gray-500/10 text-gray-400';
}

function formatDate(iso: string) {
    if (!iso) return '—';
    return new Date(iso).toLocaleString();
}
</script>
