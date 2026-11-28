<template>
    <!-- Loading -->
    <div v-if="loading" class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-10">
            <div class="gp-card p-6">
                <div class="text-sm text-slate-500">Cargando proyecto…</div>
            </div>
        </div>
    </div>

    <!-- Render normal solo si existe project -->
    <div v-else class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-6 space-y-5">
            <!-- HEADER -->
            <ProjectHeader :project="project" @change-cover="onChangeCover" />

            <!-- Indicadores (versión y progreso ya van en la cabecera) -->
            <section class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="gp-card p-4">
                    <div class="text-sm font-medium text-ink-500">Funcionalidades</div>
                    <div class="mt-1 text-lg font-bold text-ink-900">{{ features.length }}</div>
                </div>
                <div class="gp-card p-4">
                    <div class="text-sm font-medium text-ink-500">Hitos completados</div>
                    <div class="mt-1 text-lg font-bold text-ink-900">{{ milestonesDone }} de {{ milestones.length }}</div>
                </div>
                <div class="gp-card p-4">
                    <div class="text-sm font-medium text-ink-500">Actualizado</div>
                    <div class="mt-1 text-lg font-bold text-ink-900">{{ updatedAt }}</div>
                </div>
            </section>

            <!-- FOLLOW BUTTON -->
            <div class="flex items-center justify-end">
                <FollowProjectButton :slug="route.params.slug" />
            </div>

            <!-- TABS -->
            <ProjectTabs v-model="activeTab" :tabs="tabs" />

            <!-- CONTENT -->
            <div class="gp-card p-5">
                <ProjectOverviewTab v-if="activeTab === 'overview'" :project="project" :milestones="milestones"
                    :questions="questions" @go="activeTab = $event" />
                <ProjectFeaturesTab v-else-if="activeTab === 'features'" :project="project" />
                <ProjectMilestonesTab v-else-if="activeTab === 'milestones'" :milestones="milestones" />
                <ProjectInfraTab v-else-if="activeTab === 'infra'" :infra="project.infra" />
                <ProjectDemosTab v-else-if="activeTab === 'demos'" :project="project" />
                <ProjectDebateTab v-else-if="activeTab === 'debate'" :slug="project.slug" :questions="questions"
                    :viewer="project.viewer" @updated="replaceQuestion" />
                <ProjectLogsTab v-else-if="activeTab === 'logs'" :project="project" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { uniqueId } from "@/utils/id";
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProjectsStore } from "@/stores/projects";
import { useNotifyStore } from "@/stores/notify";
import { recordProjectView } from "@/services/api";

import ProjectHeader from "../components/ProjectHeader.vue";
import ProjectTabs from "../components/ProjectTabs.vue";
import FollowProjectButton from "../components/FollowProjectButton.vue";

import ProjectOverviewTab from "../components/tabs/ProjectOverviewTab.vue";
import ProjectFeaturesTab from "../components/tabs/ProjectFeaturesTab.vue";
import ProjectInfraTab from "../components/tabs/ProjectInfraTab.vue";
import ProjectDemosTab from "../components/tabs/ProjectDemosTab.vue";
import ProjectLogsTab from "../components/tabs/ProjectLogsTab.vue";
import ProjectMilestonesTab from "../components/tabs/ProjectMilestonesTab.vue";
import ProjectDebateTab from "../components/tabs/ProjectDebateTab.vue";

const store = useProjectsStore();
const route = useRoute();
const router = useRouter();
const notify = useNotifyStore();

const loading = ref(true);

const project = computed(() => store.payload ?? null);
const features = computed(() => store.payload?.features ?? []);
const milestones = computed(() => store.payload?.milestones ?? []);
const demos = computed(() => store.payload?.demos ?? []);

const milestonesDone = computed(() => milestones.value.filter((m) => m.status === "done").length);

const updatedAt = computed(() => formatUpdatedAt(project.value?.updated_at));

const questions = computed(() => store.payload?.open_questions ?? []);

/** El debate devuelve la pregunta tras cada acción: se sustituye en la ficha sin recargarla entera. */
function replaceQuestion(updated) {
    const list = store.payload?.open_questions;
    const i = list?.findIndex((q) => q.id === updated.id) ?? -1;
    if (i >= 0) list.splice(i, 1, updated);
}

const tabs = [
    { key: "overview", label: "Resumen" },
    { key: "features", label: "Funcionalidades" },
    { key: "milestones", label: "Hitos" },
    { key: "infra", label: "Infraestructura" },
    { key: "demos", label: "Demos" },
    { key: "debate", label: "Debate" },
    { key: "logs", label: "Registro" },
];

// ?tab=debate abre directamente esa pestaña (enlace del correo al dueño, vuelta tras iniciar sesión).
const activeTab = ref(typeof route.query.tab === "string" ? route.query.tab : "overview");

/**
 * Returns or creates a per-tab-session UUID stored in sessionStorage.
 * Cleared automatically when the user closes the tab.
 */
function getOrCreateSessionToken() {
    const key = 'ps_session_token';
    let token = sessionStorage.getItem(key);
    if (!token) {
        token = uniqueId();
        sessionStorage.setItem(key, token);
    }
    return token;
}

async function load(slug) {
    if (!slug) return;

    loading.value = true;
    try {
        await store.loadProjectPayload(slug);

        if (!store.payload?.id) {
            router.replace({ name: "not-found" });
            return;
        }

        // Record view non-blocking after successful load
        const sessionToken = getOrCreateSessionToken();
        recordProjectView(slug, sessionToken);
    } catch (e) {
        if (e?.response?.status === 404) {
            router.replace({ name: "not-found" });
        } else {
            console.error(e);
        }
    } finally {
        loading.value = false;
    }
}

// Reload when slug changes (navigation between projects)
watch(
    () => route.params.slug,
    (slug) => load(slug),
    { immediate: true }
);

// Avisos al volver de los enlaces del correo (confirmar suscripción o darse de baja).
// Va en setup y no en onMounted: FollowProjectButton lee la marca al montarse, antes que el padre.
handleEmailLinkReturn();

function handleEmailLinkReturn() {
    const { subscribed, unsubscribed } = route.query;
    if (subscribed !== '1' && unsubscribed !== '1') return;

    setSubscribedFlag(route.params.slug, subscribed === '1');
    if (subscribed === '1') {
        notify.success('Suscripción confirmada. Te avisaremos por correo cuando el proyecto tenga novedades.');
    } else {
        notify.success('Te has dado de baja correctamente. Ya no recibirás notificaciones de este proyecto.');
    }
    router.replace({ query: {} });
}

/** Recuerda en este navegador si se sigue el proyecto (lo lee FollowProjectButton). */
function setSubscribedFlag(slug, subscribed) {
    if (typeof slug !== 'string') return;
    try {
        if (subscribed) {
            localStorage.setItem(`ps_subscribed_${slug}`, '1');
        } else {
            localStorage.removeItem(`ps_subscribed_${slug}`);
        }
    } catch {
        // ignorar errores de storage (modo privado, etc.)
    }
}

function onChangeCover() {
    if (!store.payload) return;
    store.payload.project_image = store.payload.project_image
        ? null
        : "images/genius-order.png";
}

function formatUpdatedAt(iso) {
    if (!iso) return "—";
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return "—";
    const day = String(d.getDate()).padStart(2, "0");
    const month = String(d.getMonth() + 1).padStart(2, "0");
    const year = d.getFullYear();
    return `${day}/${month}/${year}`;
}
</script>
