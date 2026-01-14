<template>
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-6 space-y-5">
            <!-- HEADER (ahora tipo panel con cover) -->
            <ProjectHeader :project="project" @change-cover="onChangeCover" />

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
                <ProjectInfraTab v-else-if="activeTab === 'infra'" :project="project" />
                <ProjectDemosTab v-else-if="activeTab === 'demos'" :project="project" />
                <ProjectLogsTab v-else-if="activeTab === 'logs'" :project="project" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";

import ProjectHeader from "../components/ProjectHeader.vue";
import ProjectTabs from "../components/ProjectTabs.vue";

import ProjectOverviewTab from "../components/tabs/ProjectOverviewTab.vue";
import ProjectFeaturesTab from "../components/tabs/ProjectFeaturesTab.vue";
import ProjectInfraTab from "../components/tabs/ProjectInfraTab.vue";
import ProjectDemosTab from "../components/tabs/ProjectDemosTab.vue";
import ProjectLogsTab from "../components/tabs/ProjectLogsTab.vue";

// ✅ Importa el mock tal como lo devolverá el controlador
// Ajusta la ruta si tu estructura difiere:
import mock from "@/mock/project.genius-order.json";

import infraDiagram from "@/mock/project.genius-order.infra.json";


/**
 * "payload" = estructura del controlador:
 * { project, features, milestones, demos, update_logs, open_questions, sections, featured_features }
 */
const payload = ref({
    ...mock,
    project: {
        ...mock.project,
        infra_diagram: infraDiagram,
    },
});

/**
 * Normalizamos a un shape que tus componentes ya usan:
 * - project.* (name, tagline, status, visibility, version, progress, project_image)
 * - project.overview
 * - project.features, project.milestones, project.demos, project.update_logs, project.open_questions, project.sections
 * - project.updatedAt (string amigable)
 */
const project = computed(() => {
    const p = payload.value?.project ?? {};

    return {
        // del proyecto
        id: p.id,
        slug: p.slug,
        name: p.name,
        tagline: p.tagline,
        status: p.status,
        visibility: p.visibility,
        version: p.version,
        progress: p.progress,

        // ✅ imagen desde el JSON (public/images/...)
        project_image: p.project_image,

        // si tu header o cards usan updatedAt en vez de updated_at
        updatedAt: formatUpdatedAt(p.updated_at),

        // ✅ esto es lo clave
        infra_diagram: p.infra_diagram ?? null,

        // overview: movemos description a overview para el tab Overview
        overview: {
            description: p.description,
            goal: extractGoal(p.description),
        },

        // colecciones (las usamos en tabs y stats)
        features: payload.value?.features ?? [],
        milestones: payload.value?.milestones ?? [],
        demos: payload.value?.demos ?? [],
        logs: payload.value?.logs ?? [],
        open_questions: payload.value?.open_questions ?? [],
        sections: payload.value?.sections ?? [],

        // extra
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
    // Para probar el cambio de imagen sin backend:
    // Cambiamos project_image, que es lo que consume ProjectHeader
    const current = project.value.project_image;

    payload.value.project.project_image = current
        ? null
        : "images/genius-order.png";
}

/**
 * Helpers
 */
function formatUpdatedAt(iso) {
    if (!iso) return "—";
    // ISO like: 2026-01-12T19:09:20.000000Z
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return "—";
    // simple: DD/MM/YYYY
    const day = String(d.getDate()).padStart(2, "0");
    const month = String(d.getMonth() + 1).padStart(2, "0");
    const year = d.getFullYear();
    return `${day}/${month}/${year}`;
}

/**
 * Opcional: intenta extraer una "frase de objetivo" del description.
 * Si no quieres esto, déjalo fijo o elimina goal.
 */
function extractGoal(description) {
    if (!description) return "";
    const parts = String(description).split("\n\n");
    // Si hay 2 bloques, el segundo suele ser el objetivo.
    if (parts.length >= 2) return parts[1].trim();
    return "";
}
</script>
