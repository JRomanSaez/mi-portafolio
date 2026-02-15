import { defineStore } from "pinia";
import axios from "axios";

export const usePublicProjectsStore = defineStore("publicProjects", {
    state: () => ({
        user: null,
        projects: [],
        loading: false,
    }),

    actions: {
        async load(username) {
            this.loading = true;
            this.user = null;
            this.projects = [];
            try {
                const { data } = await axios.get(
                    `/api/public/users/${username}/projects`,
                );
                this.user = data.user ?? null;
                this.projects = Array.isArray(data.projects) ? data.projects : [];
            } catch (err) {
                this.user = null;
                this.projects = [];
            } finally {
                this.loading = false;
            }
        },
    },
});
