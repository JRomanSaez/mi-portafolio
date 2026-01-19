import { defineStore } from 'pinia'
import * as api from '@/services/api'

export const useProjectsStore = defineStore('projects', {
    state: () => ({
        projects: [],
        payload: null, // current project payload (public page)
        editor: null,  // current editor project model (panel editor)
        loading: false,
    }),

    actions: {
        async loadProjects() {
            this.loading = true
            try {
                this.projects = await api.fetchProjects()
            } finally {
                this.loading = false
            }
        },

        async loadProjectPayload(slug) {
            this.loading = true
            try {
                this.payload = await api.fetchProjectPayload(slug)
                return this.payload
            } finally {
                this.loading = false
            }
        },

        async loadEditorProject(slug) {
            const payload = await this.loadProjectPayload(slug)
            if (!payload) {
                this.editor = null
                return null
            }

            const p = payload.project
            this.editor = {
                id: p.id,
                slug: p.slug,
                name: p.name,
                tagline: p.tagline,
                description: p.description,
                status: p.status,
                progress: p.progress,
                project_image: p.project_image,
                version: p.version,
                visibility: p.visibility,
                contributors: p.contributors || [],
                milestones: payload.milestones || [],
                demos: payload.demos || [],
                infra: p.infra_diagram || { nodes: [], links: [] },
            }

            return this.editor
        },

        async createFromEditor(editorModel) {
            const payload = await api.createProjectPayload({ ...editorModel })
            await this.loadEditorProject(payload.project.slug)
            await this.loadProjects()
            return payload
        },

        async saveEditor(slug, editorModel) {
            const patch = {
                project: {
                    slug: editorModel.slug,
                    name: editorModel.name,
                    tagline: editorModel.tagline,
                    description: editorModel.description,
                    status: editorModel.status,
                    progress: editorModel.progress,
                    project_image: editorModel.project_image,
                    version: editorModel.version,
                    visibility: editorModel.visibility,
                    contributors: editorModel.contributors || [],
                },
                milestones: editorModel.milestones || [],
                demos: editorModel.demos || [],
                infra: editorModel.infra || { nodes: [], links: [] },
            }

            const payload = await api.updateProjectPayload(slug, patch)
            await this.loadEditorProject(payload.project.slug)
            await this.loadProjects()
            return payload
        },

        async removeProject(slug) {
            await api.deleteProject(slug)
            this.payload = null
            this.editor = null
            await this.loadProjects()
        },

        async uploadEditorImage(file) {
            if (!this.editor?.slug) {
                throw new Error('No hay slug. Crea/guarda el proyecto antes de subir imagen.')
            }

            const res = await api.uploadProjectImage(this.editor.slug, file)

            // Aquí decides: guardar url o path.
            // Para empezar: URL directamente (más simple)
            this.editor.project_image = res.url

            await this.loadProjects()
            return res
        },

        async deleteEditorImage() {
            if (!this.editor?.slug) {
                this.editor.project_image = ''
                return true
            }

            await api.deleteProjectImage(this.editor.slug)
            this.editor.project_image = ''
            await this.loadProjects()
            return true
        },
    },
})
