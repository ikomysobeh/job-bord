<template>
  <div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-8">Subscription Plans</h1>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <div v-else class="space-y-4">
      <div
        v-for="plan in plans"
        :key="plan.id"
        class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6"
      >
        <div class="flex items-start justify-between gap-4 flex-wrap">
          <div>
            <h2 class="text-lg font-bold text-white">{{ plan.name }}</h2>
            <p class="text-gray-400 text-sm mt-0.5">
              ${{ plan.price_monthly }}/mo · ${{ plan.price_yearly }}/yr
            </p>
          </div>
          <button
            class="px-4 py-2 border border-[#1e1e1e] text-gray-300 rounded-lg text-sm hover:border-[#c8ff00] hover:text-[#c8ff00] transition-colors"
            @click="editPlan = plan; editForm = { ...plan }"
          >Edit</button>
        </div>
        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
          <div><span class="text-gray-500">Max jobs:</span> <span class="text-white ml-1">{{ plan.max_active_jobs }}</span></div>
          <div><span class="text-gray-500">Auto-reject:</span> <span class="text-white ml-1">{{ plan.can_auto_reject ? 'Yes' : 'No' }}</span></div>
          <div><span class="text-gray-500">Instant interview:</span> <span class="text-white ml-1">{{ plan.can_instant_interview ? 'Yes' : 'No' }}</span></div>
          <div><span class="text-gray-500">Scheduled interview:</span> <span class="text-white ml-1">{{ plan.can_scheduled_interview ? 'Yes' : 'No' }}</span></div>
        </div>
      </div>
    </div>

    <!-- Edit Modal -->
    <div v-if="editPlan" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-2xl p-6 w-full max-w-md">
        <h2 class="text-lg font-bold text-white mb-4">Edit {{ editPlan.name }}</h2>
        <div class="space-y-3">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="text-xs text-gray-400 block mb-1">Price/mo ($)</label>
              <input v-model.number="editForm.price_monthly" type="number" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded px-3 py-2 text-white focus:outline-none focus:border-[#c8ff00]" />
            </div>
            <div>
              <label class="text-xs text-gray-400 block mb-1">Price/yr ($)</label>
              <input v-model.number="editForm.price_yearly" type="number" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded px-3 py-2 text-white focus:outline-none focus:border-[#c8ff00]" />
            </div>
          </div>
          <div>
            <label class="text-xs text-gray-400 block mb-1">Max Active Jobs</label>
            <input v-model.number="editForm.max_active_jobs" type="number" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded px-3 py-2 text-white focus:outline-none focus:border-[#c8ff00]" />
          </div>
          <div class="flex items-center gap-4">
            <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300">
              <input type="checkbox" v-model="editForm.can_auto_reject" class="accent-[#c8ff00]" /> Auto-reject
            </label>
            <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300">
              <input type="checkbox" v-model="editForm.can_instant_interview" class="accent-[#c8ff00]" /> Instant interview
            </label>
            <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300">
              <input type="checkbox" v-model="editForm.can_scheduled_interview" class="accent-[#c8ff00]" /> Scheduled
            </label>
          </div>
        </div>
        <div class="flex gap-3 mt-6">
          <button class="flex-1 py-2 border border-[#1e1e1e] rounded-lg text-gray-300" @click="editPlan = null">Cancel</button>
          <button class="flex-1 py-2 bg-[#c8ff00] text-black font-semibold rounded-lg hover:bg-[#b8ef00] transition-colors" :disabled="saving" @click="savePlan">
            {{ saving ? 'Saving…' : 'Save' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import api from '@/lib/api';

const plans = ref<any[]>([]);
const loading = ref(true);
const editPlan = ref<any>(null);
const editForm = ref<any>({});
const saving = ref(false);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/plans');
        plans.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

async function savePlan() {
    saving.value = true;
    try {
        const { data } = await api.put(`/admin/plans/${editPlan.value.id}`, editForm.value);
        const idx = plans.value.findIndex((p) => p.id === editPlan.value.id);
        if (idx !== -1) plans.value[idx] = data.plan ?? data;
        editPlan.value = null;
    } finally {
        saving.value = false;
    }
}
</script>
