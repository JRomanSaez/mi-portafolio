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
            try {
                const { data } = await axios.get(
                    `/public/users/${username}/projects`,
                );
                this.user = data.user;
                this.projects = data.projects;
            } finally {
                this.loading = false;
            }
        },
    },
});
