<template>
    <!-- Loading -->
    <div v-if="loading" class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-10">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm text-slate-500">Cargando proyecto…</div>
            </div>
        </div>
    </div>

    <!-- Render normal solo si existe project -->
    <div v-else class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-6 space-y-5">
            <!-- HEADER -->
            <ProjectHeader :project="project" @change-cover="onChangeCover" />

            <div class="flex items-center justify-end gap-2">
                <router-link :to="{ name: 'panel.projects.create' }"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-900 hover:bg-slate-50">
                    + Crear
                </router-link>

                <router-link :to="{ name: 'panel.projects.edit', params: { slug: route.params.slug } }"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    Editar
                </router-link>
            </div>

            <!-- STATS ROW -->
            <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-medium text-slate-500">Versión</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900">{{ project.version }}</div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-medium text-slate-500">Progreso</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900">{{ project.progress }}%</div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-medium text-slate-500">Features</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900">
                        {{ featuresDone }}/{{ featuresTotal }} done
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="text-xs font-medium text-slate-500">Actualizado</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900">{{ project.updatedAt }}</div>
                </div>
            </section>

            <!-- TABS -->
            <ProjectTabs v-model="activeTab" :tabs="tabs" />

            <!-- CONTENT -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <ProjectOverviewTab v-if="activeTab === 'overview'" :project="project" />
                <ProjectFeaturesTab v-else-if="activeTab === 'features'" :project="project" />
                <ProjectInfraTab v-else-if="activeTab === 'infra'" :infra="project.infra" />
                <ProjectDemosTab v-else-if="activeTab === 'demos'" :project="project" />
                <ProjectLogsTab v-else-if="activeTab === 'logs'" :project="project" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProjectsStore } from "@/stores/projects";

import ProjectHeader from "../components/ProjectHeader.vue";
import ProjectTabs from "../components/ProjectTabs.vue";

import ProjectOverviewTab from "../components/tabs/ProjectOverviewTab.vue";
import ProjectFeaturesTab from "../components/tabs/ProjectFeaturesTab.vue";
import ProjectInfraTab from "../components/tabs/ProjectInfraTab.vue";
import ProjectDemosTab from "../components/tabs/ProjectDemosTab.vue";
import ProjectLogsTab from "../components/tabs/ProjectLogsTab.vue";

const store = useProjectsStore();
const route = useRoute();
const router = useRouter();

const payload = computed(() => store.payload);

const loading = ref(true);

async function load() {
    loading.value = true;

    try {
        await store.loadProjectPayload(route.params.slug);

        // ✅ Extra safety: si por lo que sea el store no lanza error pero viene vacío
        if (!store.payload?.project?.id) {
            router.replace({ name: "not-found" }); // o { path: "/404" }
            return;
        }
    } catch (e) {
        // ✅ 404 real desde API
        if (e?.response?.status === 404) {
            router.replace({ name: "not-found" }); // o { path: "/404" }
            return;
        }

        // otros errores (500/network): decide si quieres redirigir a /500 o mostrar toast
        console.error(e);
    } finally {
        loading.value = false;
    }
}

onMounted(load);
watch(() => route.params.slug, load);

/**
 * Normalizamos a un shape que tus componentes ya usan.
 */
const project = computed(() => {
    const p = payload.value?.project ?? {};

    return {
        id: p.id,
        slug: p.slug,
        name: p.name,
        tagline: p.tagline,
        status: p.status,
        visibility: p.visibility,
        version: p.version,
        progress: p.progress,

        project_image: p.project_image,

        // OJO: en tu backend devuelves created_at/updated_at
        updatedAt: formatUpdatedAt(p.updated_at),

        infra_diagram: p.infra_diagram ?? null,

        overview: {
            description: p.description,
            goal: extractGoal(p.description),
        },

        features: payload.value?.features ?? [],
        milestones: payload.value?.milestones ?? [],
        demos: payload.value?.demos ?? [],
        infra: payload.value?.infra ?? { nodes: [], links: [] },
        // en tu payload real lo llamas update_logs, no logs
        logs: payload.value?.update_logs ?? [],
        open_questions: payload.value?.open_questions ?? [],
        sections: payload.value?.sections ?? [],

        contributors: p.contributors ?? [],
        created_at: p.created_at,
        updated_at: p.updated_at,
    };
});

const tabs = [
    { key: "overview", label: "📊 Overview" },
    { key: "features", label: "✨ Features" },
    { key: "infra", label: "🧱 Infra" },
    { key: "demos", label: "▶ Demos" },
    { key: "logs", label: "🧾 Logs" },
];

const activeTab = ref("overview");

const featuresTotal = computed(() => (project.value.features || []).length);
const featuresDone = computed(
    () => (project.value.features || []).filter((f) => f.status === "done").length
);

function onChangeCover() {
    // ⚠️ Esto muta el estado directamente; mejor usar una action del store,
    // pero lo dejo igual que lo tenías para pruebas.
    const current = project.value.project_image;

    // payload es computed (read-only), pero payload.value sí es el objeto del store
    if (payload.value?.project) {
        payload.value.project.project_image = current ? null : "images/genius-order.png";
    }
}

/**
 * Helpers
 */
function formatUpdatedAt(iso) {
    if (!iso) return "—";
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return "—";
    const day = String(d.getDate()).padStart(2, "0");
    const month = String(d.getMonth() + 1).padStart(2, "0");
    const year = d.getFullYear();
    return `${day}/${month}/${year}`;
}

function extractGoal(description) {
    if (!description) return "";
    const parts = String(description).split("\n\n");
    if (parts.length >= 2) return parts[1].trim();
    return "";
}
</script>
