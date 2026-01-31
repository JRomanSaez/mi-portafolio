import { defineStore } from "pinia";
import axios from "axios";

export const useAuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        loading: false,
        initialized: false,
        _fetchUserPromise: null,
    }),

    getters: {
        isAuthenticated: (state) => !!state.user,
    },

    actions: {
        async fetchUser() {
            if (this._fetchUserPromise) return this._fetchUserPromise;

            this.loading = true;

            this._fetchUserPromise = (async () => {
                try {
                    const { data } = await axios.get("/user", {
                        withCredentials: true,
                    });
                    this.user = data;
                    return data;
                } catch (e) {
                    this.user = null;
                    return null;
                } finally {
                    this.loading = false;
                    this.initialized = true;
                    this._fetchUserPromise = null;
                }
            })();

            return this._fetchUserPromise;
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
