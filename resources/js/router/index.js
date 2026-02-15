import { createRouter, createWebHistory } from "vue-router";
import axios from "axios";
import { useAuthStore } from "@/stores/auth";

import ProjectPage from "@/views/layouts/ProjectPage.vue";
import DashboardPage from "@/views/panel/project/DashboardPage.vue";
import InstruccionesPage from "@/views/panel/InstruccionesPage.vue";
import ProjectsPage from "@/views/panel/project/ProjectsPage.vue";
import ProjectEditorPage from "@/views/panel/project/ProjectEditorPage.vue";

import HomeView from "@/views/HomeView.vue";
import NotFound from "@/views/components/base/NotFound.vue";

import AvisoLegalPage from "@/views/legal/AvisoLegalPage.vue";
import TerminosCondicionesPage from "@/views/legal/TerminosCondicionesPage.vue";
import PoliticaPrivacidadPage from "@/views/legal/PoliticaPrivacidadPage.vue";
import PoliticaCookiesPage from "@/views/legal/PoliticaCookiesPage.vue";

import LoginPage from "@/views/auth/LoginPage.vue";
import RegisterPage from "@/views/auth/RegisterPage.vue";
import ForgotPasswordPage from "@/views/auth/ForgotPasswordPage.vue";
import ResetPasswordPage from "@/views/auth/ResetPasswordPage.vue";
import PublicUserProjectsPage from "../views/pages/PublicUserProjectsPage.vue";

const router = createRouter({
    history: createWebHistory(),
    routes: [
        /** Rutas públicas */
        { path: "/", name: "project", component: HomeView },
        {
            path: "/projects/:slug",
            name: "projects.show",
            component: ProjectPage,
        },
        {
            path: "/u/:username",
            name: "public.user",
            component: PublicUserProjectsPage,
        },

        /** Páginas legales */
        { path: "/aviso-legal", name: "legal.aviso", component: AvisoLegalPage },
        { path: "/terminos-y-condiciones", name: "legal.terminos", component: TerminosCondicionesPage },
        { path: "/politica-privacidad", name: "legal.privacidad", component: PoliticaPrivacidadPage },
        { path: "/politica-cookies", name: "legal.cookies", component: PoliticaCookiesPage },

        /** Auth */
        { path: "/login", name: "login", component: LoginPage },
        { path: "/register", name: "register", component: RegisterPage },
        {
            path: "/forgot-password",
            name: "forgot-password",
            component: ForgotPasswordPage,
        },
        {
            path: "/password-reset/:token",
            name: "password-reset",
            component: ResetPasswordPage,
            props: (route) => ({
                token: route.params.token,
            }),
        },

        /** Panel privado */
        {
            path: "/panel",
            name: "panel.dashboard",
            component: DashboardPage,
            meta: { requiresAuth: true },
        },
        {
            path: "/panel/instrucciones",
            name: "panel.instrucciones",
            component: InstruccionesPage,
            meta: { requiresAuth: true },
        },
        {
            path: "/panel/projects",
            name: "panel.projects.index",
            component: ProjectsPage,
            meta: { requiresAuth: true },
        },
        {
            path: "/panel/projects/create",
            name: "panel.projects.create",
            component: ProjectEditorPage,
            props: { mode: "create" },
            meta: { requiresAuth: true },
        },
        {
            path: "/panel/projects/:slug/edit",
            name: "panel.projects.edit",
            component: ProjectEditorPage,
            props: (route) => ({ mode: "edit", slug: route.params.slug }),
            meta: { requiresAuth: true },
        },

        /** Errores */
        {
            path: "/404",
            name: "not-found",
            component: NotFound,
            props: (route) => ({
                message: "No existe esa página.",
                from: route.query.from || null,
            }),
        },
        {
            path: "/:pathMatch(.*)*",
            redirect: (to) => ({
                name: "not-found",
                query: { from: to.fullPath },
            }),
        },
    ],
});

/** Guard */
router.beforeEach(async (to) => {
    const auth = useAuthStore();

    if (!auth.initialized) {
        await auth.fetchUser();
    }

    if (to.name === "login" && auth.isAuthenticated) {
        const redirect =
            sessionStorage.getItem("redirect_after_login") || "/panel";
        sessionStorage.removeItem("redirect_after_login");
        return redirect;
    }

    if (!to.meta.requiresAuth) return true;

    if (!auth.isAuthenticated) {
        sessionStorage.setItem("redirect_after_login", to.fullPath);
        return { name: "login" };
    }

    return true;
});

export default router;
