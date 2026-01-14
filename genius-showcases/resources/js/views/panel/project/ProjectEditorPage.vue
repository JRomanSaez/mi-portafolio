<template>
    <div class="min-h-screen bg-slate-50">
        <div class="bg-gradient-to-r from-emerald-50 via-white to-indigo-50">
            <div class="mx-auto max-w-6xl px-6 py-10">
                <EditorHeader :mode="mode" :project="project" :isDirty="isDirty" @save="save" @reset="reset"
                    @delete="confirmDeleteProject = true" />

                <EditorTabs v-model="tab" />
            </div>
        </div>

        <div class="mx-auto max-w-6xl px-6 py-10">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <OverviewForm v-if="tab === 'overview'" v-model="project" @removeImage="project.project_image = ''" />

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
import { computed, reactive, ref, watch } from "vue";

import EditorHeader from "@/views/panel/project/components/project-editor/EditorHeader.vue";
import EditorTabs from "@/views/panel/project/components/project-editor/EditorTabs.vue";
import OverviewForm from "@/views/panel/project/components/project-editor/OverviewForm.vue";
import MilestonesEditor from "@/views/panel/project/components/project-editor/MilestonesEditor.vue";
import DemosManager from "@/views/panel/project/components/project-editor/DemosManager.vue";
import InfraBoard from "@/views/panel/project/components/project-editor/InfraBoard.vue";
import DangerZone from "@/views/panel/project/components/project-editor/DangerZone.vue";
import ConfirmModal from "@/views/panel/project/components/project-editor/ConfirmModal.vue";

/**
 * mode:
 * - 'edit': precarga datos
 * - 'create': estructura vacía
 */
const mode = ref("edit"); // cambia a 'create' para ver modo crear

const initialEditProject = {
    id: 1,
    slug: "genius-order",
    name: "Genius Order",
    tagline: "Ecommerce construido como producto en evolución",
    description:
        "Genius Order es una plataforma de ecommerce pensada para construir un flujo de compra sólido, operable y escalable desde el primer momento.\n\nEl objetivo no es solo vender, sino ofrecer una base técnica clara que permita crecer en funcionalidades, integraciones y control operativo.",
    status: "building",
    progress: 38,
    project_image: "images/genius-order.png",
    version: "0.3.0",
    visibility: "public",
    contributors: ["juan@genius.dev"],
    milestones: [
        { id: 1, title: "Checkout funcional (sin pagos)", description: "Flujo completo carrito → confirmación.", status: "in_progress" },
        { id: 2, title: "Integración de pagos", description: "Primer proveedor de pago integrado.", status: "planned" },
    ],
    demos: [
        {
            id: 1,
            type: "video",
            title: "Flujo de carrito",
            description: "Añadir productos, modificar cantidades y persistencia.",
            status: "published",
            provider: "youtube",
            url: "https://www.youtube.com/watch?v=aqz-KE-bpKQ",
            thumbnail: "https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80",
            duration_sec: 92,
        },
    ],
    infra: {
        nodes: [
            { id: "n1", label: "Laravel API", x: 60, y: 80 },
            { id: "n2", label: "Vue Front", x: 320, y: 180 },
            { id: "n3", label: "MySQL", x: 560, y: 80 },
        ],
        links: [
            { id: "l1", from: "n2", to: "n1" },
            { id: "l2", from: "n1", to: "n3" },
        ],
    },
};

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

function deepClone(obj) {
    return JSON.parse(JSON.stringify(obj));
}

const base = computed(() => (mode.value === "edit" ? initialEditProject : emptyProject));

const project = reactive(deepClone(base.value));
const lastSavedSnapshot = ref(JSON.stringify(project));

watch(
    () => mode.value,
    () => {
        Object.assign(project, deepClone(base.value));
        lastSavedSnapshot.value = JSON.stringify(project);
    }
);

const tab = ref("overview");
const confirmDeleteProject = ref(false);

const isDirty = computed(() => JSON.stringify(project) !== lastSavedSnapshot.value);

function save() {
    // demo: “guardado” = snapshot
    lastSavedSnapshot.value = JSON.stringify(project);
}

function reset() {
    Object.assign(project, deepClone(base.value));
}

function deleteProject() {
    // demo: limpiar y pasar a modo create
    mode.value = "create";
    confirmDeleteProject.value = false;
}
</script>
