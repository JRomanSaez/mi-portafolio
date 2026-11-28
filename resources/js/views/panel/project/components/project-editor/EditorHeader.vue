<template>
    <div class="py-2">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-brand-700">
                    {{ mode === "create" ? "Nuevo proyecto" : "Editor de proyecto" }}
                </p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-ink-900 break-words">
                    {{ project.name || "Sin título" }}
                </h1>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <ProjectMetaBadges :status="project.status || 'planned'" :visibility="project.visibility || 'private'" />
                    <span v-if="project.version" class="gp-pill">{{ versionLabel(project.version) }}</span>
                    <span class="gp-pill">Progreso {{ project.progress ?? 0 }} %</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span v-if="isDirty && !saving" class="gp-pill gp-pill--action">Cambios sin guardar</span>
                <router-link v-if="project?.slug" :to="{ name: 'projects.show', params: { slug: project.slug } }"
                    class="gp-btn gp-btn-secondary">
                    <UiIcon name="eye" /> Ver
                </router-link>
                <button type="button" class="gp-btn gp-btn-primary" :disabled="saving" @click="onSave">
                    <UiIcon name="save" /> Guardar cambios
                </button>
                <button type="button" class="gp-btn gp-btn-danger" @click="$emit('delete')">
                    <UiIcon name="trash" /> Eliminar
                </button>
            </div>
        </div>
    </div>

    <!-- Wrapper: UiBlocker -->
    <UiBlocker :show="saving" title="Guardando" :messages="[
        'Guardando tu proyecto…',
        'Estamos preparando todo…',
        'Enseguida estará disponible…',
    ]" :rotateEvery="1800" hint="No cierres esta ventana." :showProgress="true" />
</template>

<script setup>
import ProjectMetaBadges from "@/views/components/ProjectMetaBadges.vue";
import UiIcon from "@/views/components/icons/UiIcon.vue";
import { versionLabel } from "@/utils/mapper";
import { ref } from "vue";
import UiBlocker from "@/views/components/base/UiBlocker.vue";
defineProps({
    mode: String,
    project: Object,
    isDirty: Boolean,
});
const emit = defineEmits(["save", "reset", "delete"]);

const saving = ref(false);

async function onSave() {
    try {
        saving.value = true;
        // Permitimos async del padre
        await Promise.all([
            Promise.resolve(emit("save")),
            delay(2000), // ⏱ mínimo 1 segundo
        ]);
    } finally {
        saving.value = false;
    }
}

function delay(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
}
</script>
