<template>
  <div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-6">Audit Log</h1>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <div v-else class="bg-[#141414] border border-[#1e1e1e] rounded-xl overflow-hidden">
      <table class="w-full">
        <thead>
          <tr class="border-b border-[#1e1e1e]">
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Time</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Admin</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Action</th>
            <th class="px-6 py-3 text-left text-xs text-gray-500 uppercase">Target</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#1e1e1e]">
          <tr v-for="log in logs" :key="log.id" class="hover:bg-[#1e1e1e] transition-colors">
            <td class="px-6 py-4 text-gray-400 text-sm whitespace-nowrap">{{ formatDate(log.created_at) }}</td>
            <td class="px-6 py-4 text-white text-sm">{{ log.user?.name ?? log.user_id }}</td>
            <td class="px-6 py-4">
              <span class="px-2 py-0.5 bg-[#1e1e1e] text-gray-300 rounded text-xs">{{ log.action }}</span>
            </td>
            <td class="px-6 py-4 text-gray-400 text-sm">
              {{ log.auditable_type ? log.auditable_type.split('\\').pop() + ' #' + log.auditable_id : '—' }}
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="!logs.length" class="px-6 py-8 text-center text-gray-500 text-sm">No audit logs yet.</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import api from '@/lib/api';

const logs = ref<any[]>([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/audit-logs');
        logs.value = data.data ?? data;
    } finally {
        loading.value = false;
    }
});

function formatDate(iso: string) {
    return new Date(iso).toLocaleString();
}
</script>
