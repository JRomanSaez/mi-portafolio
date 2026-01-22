<template>
    <div class="min-h-screen bg-slate-50">

        <!-- Sticky global -->
        <div class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto max-w-6xl px-6 py-4">
                <EditorHeader :mode="mode" :project="project" :isDirty="isDirty" @save="save" @reset="reset"
                    @delete="confirmDeleteProject = true" />

                <!-- Mensaje de error al guardar -->
                <div v-if="saveError" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                    {{ saveError }}
                </div>

                <EditorTabs v-model="tab" class="mt-4" />
            </div>
        </div>

        <!-- Contenido (puedes mantener el gradiente como “hero” si quieres) -->
        <div class="bg-gradient-to-r from-emerald-50 via-white to-indigo-50">
            <div class="mx-auto max-w-6xl px-6 py-6">
                <!-- opcional: algo visual -->
            </div>
        </div>

        <div class="mx-auto max-w-6xl px-6 py-10">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <OverviewForm v-if="tab === 'overview'" :mode="props.mode" v-model="project"
                    @removeImage="project.project_image = ''" />
                <InfraBoard v-else-if="tab === 'infra'" v-model="project.infra" />
                <MilestonesEditor v-else-if="tab === 'milestones'" v-model="project.milestones" />
                <DemosManager v-else-if="tab === 'demos'" v-model="project.demos" />
            </div>

            <DangerZone class="mt-6" :mode="mode" @reset="reset" @delete="confirmDeleteProject = true" />
        </div>

        <ConfirmModal v-model="confirmDeleteProject" title="Eliminar proyecto"
            description="Esta acción eliminará el proyecto (en esta demo solo limpiará el estado en memoria)."
            confirmText="Eliminar" danger @confirm="deleteProject" />
    </div>
</template>


<script setup>
import { computed, reactive, ref, watch, onMounted } from "vue";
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

const props = defineProps({
    mode: { type: String, default: "edit" },
    slug: { type: String, default: "" },
});

const projects = useProjectsStore();
const route = useRoute();
const router = useRouter();

const tab = ref("overview");
const confirmDeleteProject = ref(false);

// --- Validación / UI feedback ---
const saveError = ref("");

function deepClone(obj) {
    return JSON.parse(JSON.stringify(obj));
}

const emptyProject = {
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
};

const project = reactive(deepClone(emptyProject));
const lastSavedSnapshot = ref(JSON.stringify(project));

const slugIsValid = computed(() => {
    // minúsculas/números/guiones, sin espacios, min 3, sin guiones dobles
    const s = (project.slug || "").trim();
    return /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(s) && s.length >= 3;
});

// Limpia el error cuando el usuario edita el slug
watch(
    () => project.slug,
    () => {
        if (saveError.value) saveError.value = "";
    }
);

async function loadEditor() {
    if (props.mode === "create") {
        Object.assign(project, deepClone(emptyProject));
        lastSavedSnapshot.value = JSON.stringify(project);
        return;
    }

    const slug = props.slug || route.params.slug;
    const editor = await projects.loadEditorProject(slug);

    if (!editor) {
        Object.assign(project, deepClone(emptyProject));
        lastSavedSnapshot.value = JSON.stringify(project);
        return;
    }

    Object.assign(project, deepClone(editor));
    lastSavedSnapshot.value = JSON.stringify(project);
}

onMounted(loadEditor);
watch(() => props.slug, loadEditor);

// --- Guardado: Saber si hay cambios ---
const isDirty = computed(() => JSON.stringify(project) !== lastSavedSnapshot.value);

async function save() {

    // Modo "create"
    if (props.mode === "create") {
        const slug = (project.slug || "").trim();

        if (!slug) {
            saveError.value = "Debes indicar un slug antes de guardar el proyecto.";
            return;
        }

        if (!slugIsValid.value) {
            saveError.value = "El slug no es válido. Usa minúsculas, números y guiones (ej: mi-proyecto-1).";
            return;
        }

        try {
            const payload = await projects.createFromEditor(project);
            router.push({ name: "panel.projects.edit", params: { slug: payload.project.slug } });
            return;
        } catch (error) {
            saveError.value = error.message;
            return;
        }
    }

    // Modo "edit"
    try {
        const slug = props.slug || route.params.slug;
        await projects.saveEditor(slug, project);
        lastSavedSnapshot.value = JSON.stringify(project);
    } catch (error) {
        saveError.value = error.message;
        return;
    }
    
}

function reset() {
    Object.assign(project, JSON.parse(lastSavedSnapshot.value));
    saveError.value = "";
}

async function deleteProject() {
    const slug = props.slug || route.params.slug;
    if (slug) {
        await projects.removeProject(slug);
    }
    confirmDeleteProject.value = false;
    router.push({ name: "panel.projects.create" });
}
</script>
