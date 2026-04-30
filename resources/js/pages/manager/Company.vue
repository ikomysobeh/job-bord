<template>
  <div class="max-w-2xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-white mb-8">Company Profile</h1>

    <div v-if="loading" class="text-center py-20 text-gray-500">Loading…</div>

    <form v-else @submit.prevent="save" class="space-y-6">
      <!-- Logo -->
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-4">Company Logo</h2>
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 rounded-xl bg-[#1e1e1e] flex items-center justify-center overflow-hidden">
            <img v-if="logoPreview" :src="logoPreview" alt="Logo" class="w-full h-full object-cover" />
            <span v-else class="text-2xl font-bold text-gray-500">{{ form.name?.[0] }}</span>
          </div>
          <div>
            <input type="file" id="logo" accept="image/*" class="hidden" @change="handleLogo" />
            <label for="logo" class="px-4 py-2 border border-[#1e1e1e] rounded-lg text-sm text-gray-300 cursor-pointer hover:border-[#c8ff00] transition-colors">
              Upload Logo
            </label>
            <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 2MB</p>
          </div>
        </div>
      </div>

      <!-- Basic info -->
      <div class="bg-[#141414] border border-[#1e1e1e] rounded-xl p-6 space-y-4">
        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wide">Company Info</h2>

        <div>
          <label class="text-sm text-gray-400 block mb-1">Company Name *</label>
          <input v-model="form.name" type="text" required class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-[#c8ff00]" />
        </div>

        <div>
          <label class="text-sm text-gray-400 block mb-1">Industry</label>
          <input v-model="form.industry" type="text" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-[#c8ff00]" />
        </div>

        <div>
          <label class="text-sm text-gray-400 block mb-1">Website</label>
          <input v-model="form.website" type="url" placeholder="https://…" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-[#c8ff00]" />
        </div>

        <div>
          <label class="text-sm text-gray-400 block mb-1">Location</label>
          <input v-model="form.location" type="text" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-[#c8ff00]" />
        </div>

        <div>
          <label class="text-sm text-gray-400 block mb-1">Description</label>
          <textarea v-model="form.description" rows="4" class="w-full bg-[#0f0f0f] border border-[#1e1e1e] rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-[#c8ff00] resize-none" />
        </div>
      </div>

      <div class="flex items-center justify-between">
        <p v-if="saved" class="text-[#c8ff00] text-sm">Changes saved!</p>
        <p v-if="errorMsg" class="text-red-400 text-sm">{{ errorMsg }}</p>
        <button
          type="submit"
          class="ml-auto px-6 py-2.5 bg-[#c8ff00] text-black font-semibold rounded-lg hover:bg-[#b8ef00] transition-colors disabled:opacity-50"
          :disabled="saving"
        >
          {{ saving ? 'Saving…' : 'Save Changes' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import { useAuthStore } from '@/stores/auth';
import api from '@/lib/api';

const auth = useAuthStore();
const loading = ref(true);
const saving = ref(false);
const saved = ref(false);
const errorMsg = ref('');
const logoPreview = ref<string | null>(null);
let logoFile: File | null = null;

const form = reactive({
    name: '',
    industry: '',
    website: '',
    location: '',
    description: '',
});

onMounted(async () => {
    try {
        const { data } = await api.get('/auth/me');
        const company = data.company;
        if (company) {
            form.name = company.name ?? '';
            form.industry = company.industry ?? '';
            form.website = company.website ?? '';
            form.location = company.location ?? '';
            form.description = company.description ?? '';
            if (company.logo_path) logoPreview.value = `/storage/${company.logo_path}`;
        }
    } finally {
        loading.value = false;
    }
});

function handleLogo(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;
    logoFile = file;
    logoPreview.value = URL.createObjectURL(file);
}

async function save() {
    saving.value = true;
    saved.value = false;
    errorMsg.value = '';
    try {
        const payload = new FormData();
        Object.entries(form).forEach(([k, v]) => payload.append(k, v ?? ''));
        if (logoFile) payload.append('logo', logoFile);
        await api.put('/manager/company', payload, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        saved.value = true;
        setTimeout(() => (saved.value = false), 3000);
    } catch (e: any) {
        errorMsg.value = e.response?.data?.message ?? 'Save failed.';
    } finally {
        saving.value = false;
    }
}
</script>
