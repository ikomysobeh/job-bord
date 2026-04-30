import axios from 'axios';
import { useAuthStore } from '@/stores/auth';

const api = axios.create({
    baseURL: '/api',
    withCredentials: true,
    headers: {
        'ngrok-skip-browser-warning': 'true', // ← THIS BYPASSES THE WARNING
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

// Attach Bearer token + Echo socket ID on every request
api.interceptors.request.use((config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    // X-Socket-ID lets the backend's toOthers() exclude the current browser tab
    const socketId = (window as any).Echo?.socketId?.();
    if (socketId) {
        config.headers['X-Socket-ID'] = socketId;
    }
    return config;
});

// Handle 401 globally — clear stored token
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            localStorage.removeItem('auth_token');
            const auth = useAuthStore();
            auth.clearToken();
        }
        return Promise.reject(error);
    },
);

export default api;
