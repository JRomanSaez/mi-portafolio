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
import { computed, ref, watch } from "vue";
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

const loading = ref(true);

const project = computed(() => store.payload?.project ?? null);
const features = computed(() => store.payload?.features ?? []);
const milestones = computed(() => store.payload?.milestones ?? []);
const demos = computed(() => store.payload?.demos ?? []);
const infra = computed(() => store.payload?.infra ?? { nodes: [], links: [] });
const logs = computed(() => store.payload?.update_logs ?? []);

const featuresTotal = computed(() => features.value.length);
const featuresDone = computed(() => features.value.filter((f) => f.status === "done").length);

const updatedAt = computed(() => formatUpdatedAt(project.value?.updated_at));

const tabs = [
    { key: "overview", label: "📊 Overview" },
    { key: "features", label: "✨ Features" },
    { key: "infra", label: "🧱 Infra" },
    { key: "demos", label: "▶ Demos" },
    { key: "logs", label: "🧾 Logs" },
];

const activeTab = ref("overview");

async function load(slug) {
    if (!slug) return;

    loading.value = true;
    try {
        await store.loadProjectPayload(slug);

        if (!store.payload?.project?.id) {
            router.replace({ name: "not-found" });
        }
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

// Un solo sitio donde cargas (y recargas al cambiar slug)
watch(
    () => route.params.slug,
    (slug) => load(slug),
    { immediate: true }
);

function onChangeCover() {
    // Mejor: crea una action en el store si esto se va a quedar.
    // Aquí lo dejo “simple” para demo:
    if (!store.payload?.project) return;

    store.payload.project.project_image = store.payload.project.project_image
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
