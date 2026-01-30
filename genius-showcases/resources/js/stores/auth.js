import { defineStore } from "pinia";
import axios from "axios";

export const useAuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        loading: false,
        initialized: false,
    }),

    getters: {
        isAuthenticated: (state) => !!state.user,
    },

    actions: {
        async fetchUser() {
            // Evita spamear llamadas
            if (this.loading) return;

            this.loading = true;
            try {
                const { data } = await axios.get("/user", {
                    withCredentials: true,
                });
                this.user = data;
            } catch {
                this.user = null;
            } finally {
                this.loading = false;
                this.initialized = true;
            }
        },

        async register(payload) {
            await axios.get("/sanctum/csrf-cookie", { withCredentials: true });
            await axios.post("/register", payload, { withCredentials: true });
            await this.fetchUser(); // 👈 para que el NavBar se actualice
        },

        async login(payload) {
            await axios.get("/sanctum/csrf-cookie", { withCredentials: true });
            await axios.post("/login", payload, { withCredentials: true });
            await this.fetchUser(); // 🔥 aquí actualiza el store
        },

        async logout() {
            try {
                await axios.post("/logout", null, { withCredentials: true });
            } finally {
                this.user = null;
                this.initialized = true;
            }
        },
        async requestPasswordReset(payload) {
            await axios.get("/sanctum/csrf-cookie", { withCredentials: true });
            // Laravel suele usar POST /forgot-password
            return axios.post("/forgot-password", payload, {
                withCredentials: true,
            });
        },
        async resetPassword(payload) {
            await axios.get("/sanctum/csrf-cookie", { withCredentials: true });
            const res = await axios.post("/reset-password", payload, {
                withCredentials: true,
            });
            await this.fetchUser().catch(() => {});

            return res;
        },
    },
});
