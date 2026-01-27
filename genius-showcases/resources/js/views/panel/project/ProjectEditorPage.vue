<template>
    <div class="min-h-screen bg-slate-50">
        <!-- Sticky global -->
        <div class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto max-w-6xl px-6 py-4">
                <EditorHeader :mode="mode" :project="project" :isDirty="isDirty" @save="save" @reset="reset"
                    @delete="confirmDeleteProject = true" />

                <div v-if="saveError" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                    {{ saveError }}
                </div>

                <EditorTabs v-model="tab" class="mt-4" />
            </div>
        </div>

        <div class="bg-gradient-to-r from-emerald-50 via-white to-indigo-50">
            <div class="mx-auto max-w-6xl px-6 py-6"></div>
        </div>

        <div class="mx-auto max-w-6xl px-6 py-10">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <OverviewForm v-if="tab === 'overview'" :mode="mode" v-model="project"
                    @removeImage="project.project_image = ''" />

                <FeaturesEditor v-else-if="tab === 'features'" v-model="project.features" />
                <InfraBoard v-else-if="tab === 'infra'" v-model="project.infra" />
                <MilestonesEditor v-else-if="tab === 'milestones'" v-model="project.milestones" />
                <DemosManager v-else-if="tab === 'demos'" v-model="project.demos" />
            </div>

            <DangerZone class="mt-6" :mode="mode" @reset="reset" @delete="confirmDeleteProject = true" />
        </div>

        <ConfirmModal v-model="confirmDeleteProject" title="Eliminar proyecto"
            description="Esta acción eliminará el proyecto." confirmText="Eliminar" danger @confirm="deleteProject" />
    </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProjectsStore } from "@/stores/projects";

import EditorHeader from "@/views/panel/project/components/project-editor/EditorHeader.vue";
import EditorTabs from "@/views/panel/project/components/project-editor/EditorTabs.vue";
import OverviewForm from "@/views/panel/project/components/project-editor/OverviewForm.vue";
import MilestonesEditor from "@/views/panel/project/components/project-editor/MilestonesEditor.vue";
import DemosManager from "@/views/panel/project/components/project-editor/DemosManager.vue";
import InfraBoard from "@/views/panel/project/components/project-editor/InfraBoard.vue";
import DangerZone from "@/views/panel/project/components/project-editor/DangerZone.vue";
import ConfirmModal from "@/views/panel/project/components/project-editor/ConfirmModal.vue";
import FeaturesEditor from "@/views/panel/project/components/project-editor/FeaturesEditor.vue";

const props = defineProps({
    mode: { type: String, default: "edit" }, // "create" | "edit"
    slug: { type: String, default: "" },
});

const store = useProjectsStore();
const route = useRoute();
const router = useRouter();

const tab = ref("overview");
const confirmDeleteProject = ref(false);
const saveError = ref("");

// Modelo base para CREATE (shape estable)
const EMPTY = {
    id: null,
    slug: "",
    name: "",
    tagline: "",
    description: "",
    status: "planned",
    progress: 0,
    project_image: "",
    version: "0.1.0",
    visibility: "private",
    contributors: [],
    milestones: [],
    demos: [],
    infra: { nodes: [], links: [] },
    features: [],
    open_questions: [],
    update_logs: [],
};

// Draft local editable
const project = ref(clone(EMPTY));

// Snapshot del último guardado
const lastSavedSnapshot = ref(serialize(project.value));

// slug real (una sola fuente)
const currentSlug = computed(() => props.slug || route.params.slug || "");

// isDirty
const isDirty = computed(() => serialize(project.value) !== lastSavedSnapshot.value);

// validación slug
const slugIsValid = computed(() => {
    const s = (project.value.slug || "").trim();
    return /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(s) && s.length >= 3;
});

// Cargar proyecto (create vs edit)
async function load() {
    saveError.value = "";

    if (props.mode === "create") {
        apply(EMPTY);
        return;
    }

    const slug = currentSlug.value;
    if (!slug) {
        apply(EMPTY);
        return;
    }

    try {
        const editor = await store.loadEditorProject(slug);
        apply(editor || EMPTY);
    } catch (error) {
        if (error?.response?.status === 404 && error?.response?.data?.error === "project_not_found") {
            await router.push({ name: "panel.projects.create" });
        }
    }
}

// Carga inicial + recarga si cambia el slug
watch(currentSlug, load, { immediate: true });

// Limpia error cuando el usuario cambia el slug
watch(
    () => project.value.slug,
    () => {
        if (saveError.value) saveError.value = "";
    }
);

// Guardar (create vs edit)
async function save() {
    saveError.value = "";

    // CREATE
    if (props.mode === "create") {
        const slug = (project.value.slug || "").trim();

        if (!slug) return (saveError.value = "Debes indicar un slug antes de guardar el proyecto.");
        if (!slugIsValid.value) {
            return (saveError.value =
                "El slug no es válido. Usa minúsculas, números y guiones (ej: mi-proyecto-1).");
        }

        try {
            const created = await store.createFromEditor(project.value);

            apply(created || store.current || project.value);

            await router.push({ name: "panel.projects.edit", params: { slug: created?.slug || project.value.slug } });
            return;
        } catch (e) {
            if (e?.response?.status === 409 && e?.response?.data?.error === "project_slug_taken") {
                return (saveError.value = "El slug ya esta en uso.");
            }
            saveError.value = friendlyError(e);
            return;
        }
    }

    // EDIT
    try {
        const slug = currentSlug.value;
        await store.saveEditor(slug, project.value);

        apply(store.current || project.value);
    } catch (e) {
        saveError.value = friendlyError(e);
    }
}

function reset() {
    apply(JSON.parse(lastSavedSnapshot.value));
    saveError.value = "";
}

async function deleteProject() {
    const slug = currentSlug.value;
    if (slug) await store.removeProject(slug);

    confirmDeleteProject.value = false;
    await router.push({ name: "panel.projects.create" });
}

// Helpers mínimos
function apply(data) {
    project.value = clone(data);
    lastSavedSnapshot.value = serialize(project.value);
}

function clone(obj) {
    return JSON.parse(JSON.stringify(obj));
}

/**
 * Serializa SOLO datos, evitando estructuras circulares/reactivas.
 * - Si llega algo raro, se descarta lo no serializable.
 */
function serialize(input) {
    return JSON.stringify(input, (key, value) => {
        // Evitar refs/computed/store/reactivos raros que meten ciclos (ReactiveEffect, etc.)
        if (value && typeof value === "object") {
            // Si parece un Ref (tiene .value), serializamos su value
            if (Object.prototype.hasOwnProperty.call(value, "value") && Object.keys(value).length <= 3) {
                try {
                    return value.value;
                } catch {
                    return undefined;
                }
            }
            // Quitar cosas típicamente no serializables
            if (value.constructor && ["ReactiveEffect"].includes(value.constructor.name)) return undefined;
        }
        if (typeof value === "function") return undefined;
        return value;
    });
}

function friendlyError(e) {
    return e?.response?.data?.message || e?.message || "Error guardando el proyecto.";
}
</script>
