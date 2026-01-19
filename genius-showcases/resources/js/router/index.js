import { createRouter, createWebHistory } from 'vue-router'

import ProjectPage from '@/views/layouts/ProjectPage.vue'
import DashboardPage from '@/views/panel/project/DashboardPage.vue'
import ProjectsPage from '@/views/panel/project/ProjectsPage.vue'

// NUEVO: editor (create/edit)
import ProjectEditorPage from '@/views/panel/project/ProjectEditorPage.vue'
import HomeView from '../views/HomeView.vue'
import NotFound from '../views/components/base/NotFound.vue'

export default createRouter({
    history: createWebHistory(),
    routes: [
        /** Rutas públicas */
        { path: '/', name: 'project', component: HomeView },
        { path: '/projects/:slug', name: 'projects.show', component: ProjectPage },

        /** Panel privado de usuario registrado */
        { path: '/panel', name: 'panel.dashboard', component: DashboardPage },
        { path: '/panel/projects', name: 'panel.projects.index', component: ProjectsPage },

        /** Nuevo proyecto */
        {
            path: '/panel/projects/create',
            name: 'panel.projects.create',
            component: ProjectEditorPage,
            props: { mode: 'create' }, // editor vacío
        },
        /** Editar un proyecto */
        {
            path: '/panel/projects/:slug/edit',
            name: 'panel.projects.edit',
            component: ProjectEditorPage,
            props: route => ({ mode: 'edit', slug: route.params.slug }),
        },
        /** Gestión de errores */
        // 404 explícita
        { path: '/404', name: 'not-found', component: NotFound, props: { message: 'No existe esa página.' } },

        // catch-all (cualquier ruta no definida)
        { path: '/:pathMatch(.*)*', redirect: '/404' },
    ],
})
