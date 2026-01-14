import { createRouter, createWebHistory } from 'vue-router'

import ProjectPage from '@/views/layouts/ProjectPage.vue'
import DashboardPage from '@/views/panel/project/DashboardPage.vue'
import ProjectsPage from '@/views/panel/project/ProjectsPage.vue'

// NUEVO: editor (create/edit)
import ProjectEditorPage from '@/views/panel/project/ProjectEditorPage.vue'

export default createRouter({
    history: createWebHistory(),
    routes: [
        // Público
        { path: '/', redirect: '/projects/genius-order' },
        { path: '/projects/:slug', name: 'projects.show', component: ProjectPage },

        // Panel (privado más adelante)
        { path: '/panel', name: 'panel.dashboard', component: DashboardPage },
        { path: '/panel/projects', name: 'panel.projects.index', component: ProjectsPage },

        // NUEVO: Create
        {
            path: '/panel/projects/create',
            name: 'panel.projects.create',
            component: ProjectEditorPage,
            props: { mode: 'create' }, // editor vacío
        },

        // NUEVO: Edit
        {
            path: '/panel/projects/:slug/edit',
            name: 'panel.projects.edit',
            component: ProjectEditorPage,
            props: route => ({ mode: 'edit', slug: route.params.slug }),
        },
    ],
})
