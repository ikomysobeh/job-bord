import { defineStore } from 'pinia';
import { ref } from 'vue';
import api from '@/lib/api';

export interface Application {
    id: number;
    status: string;
    match_score: number | null;
    match_breakdown: { strong: string[]; weak: string[] } | null;
    cover_letter: string | null;
    viewed_at: string | null;
    job: { id: number; title: string; company: { name: string } } | null;
    candidate: { id: number; headline: string; resume_url: string | null; user: { name: string; email: string } } | null;
    answers: { id: number; question: { question: string; type: string }; answer: string }[];
    created_at: string;
}

export const useApplicationStore = defineStore('applications', () => {
    const applications = ref<Application[]>([]);
    const currentApplication = ref<Application | null>(null);
    const pagination = ref<{ current_page: number; last_page: number; total: number } | null>(null);

    // Candidate: fetch my applications
    async function fetchMyApplications() {
        const { data } = await api.get('/candidate/applications');
        applications.value = data.data;
        pagination.value = data.meta ?? null;
    }

    // Candidate: show one application
    async function fetchMyApplication(id: number) {
        const { data } = await api.get(`/candidate/applications/${id}`);
        currentApplication.value = data.data;
    }

    // Manager: fetch applications (optionally filtered by job)
    async function fetchManagerApplications(params: Record<string, string | number> = {}) {
        const { data } = await api.get('/manager/applications', { params });
        applications.value = data.data;
        pagination.value = data.meta ?? null;
    }

    // Manager: view one application
    async function fetchManagerApplication(id: number) {
        const { data } = await api.get(`/manager/applications/${id}`);
        currentApplication.value = data.data;
    }

    // Manager: update application status
    async function updateStatus(id: number, status: string) {
        const { data } = await api.put(`/manager/applications/${id}/status`, { status });
        return data.data;
    }

    // Candidate: apply to job
    async function apply(jobId: number, payload: FormData) {
        const { data } = await api.post(`/jobs/${jobId}/apply`, payload, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        return data.data;
    }

    return { applications, currentApplication, pagination, fetchMyApplications, fetchMyApplication, fetchManagerApplications, fetchManagerApplication, updateStatus, apply };
});
