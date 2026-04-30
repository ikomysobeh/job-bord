import { defineStore } from 'pinia';
import { ref } from 'vue';
import api from '@/lib/api';

export interface Job {
    id: number;
    title: string;
    description: string;
    location: string;
    type: string;
    salary_min: number | null;
    salary_max: number | null;
    status: string;
    application_deadline: string | null;
    company: {
        id: number;
        name: string;
        logo_url: string | null;
    };
    screening_questions?: ScreeningQuestion[];
    applications_count?: number;
    created_at: string;
}

export interface ScreeningQuestion {
    id: number;
    question: string;
    type: 'multiple_choice' | 'yes_no' | 'open_text';
    options: string[] | null;
    weight: number;
}

export const useJobStore = defineStore('jobs', () => {
    const jobs = ref<Job[]>([]);
    const currentJob = ref<Job | null>(null);
    const pagination = ref<{ current_page: number; last_page: number; total: number } | null>(null);

    async function fetchPublicJobs(params: Record<string, string | number> = {}) {
        const { data } = await api.get('/jobs', { params });
        jobs.value = data.data;
        pagination.value = data.meta ?? null;
    }

    async function fetchJob(id: number) {
        const { data } = await api.get(`/jobs/${id}`);
        currentJob.value = data.data;
    }

    async function fetchManagerJobs(params: Record<string, string | number> = {}) {
        const { data } = await api.get('/manager/jobs', { params });
        jobs.value = data.data;
        pagination.value = data.meta ?? null;
    }

    async function createJob(payload: Partial<Job>) {
        const { data } = await api.post('/manager/jobs', payload);
        return data.data;
    }

    async function updateJob(id: number, payload: Partial<Job>) {
        const { data } = await api.put(`/manager/jobs/${id}`, payload);
        return data.data;
    }

    async function publishJob(id: number) {
        const { data } = await api.post(`/manager/jobs/${id}/publish`);
        return data.data;
    }

    async function closeJob(id: number) {
        const { data } = await api.post(`/manager/jobs/${id}/close`);
        return data.data;
    }

    async function deleteJob(id: number) {
        await api.delete(`/manager/jobs/${id}`);
    }

    return { jobs, currentJob, pagination, fetchPublicJobs, fetchJob, fetchManagerJobs, createJob, updateJob, publishJob, closeJob, deleteJob };
});
