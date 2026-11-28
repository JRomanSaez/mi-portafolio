<template>
    <div class="gp-card">
        <div class="grid grid-cols-1 gap-4 p-5 md:grid-cols-12 md:gap-6">
            <!-- Portada -->
            <div class="md:col-span-5">
                <div class="aspect-[16/10] overflow-hidden rounded-xl border border-ink-200 bg-brand-50">
                    <img v-if="coverSrc && !coverFailed" :src="coverSrc" :alt="`Portada de ${project.name}`"
                        class="h-full w-full object-contain" @error="coverFailed = true" />
                    <!-- Sin imagen: iniciales del proyecto sobre el fondo suave de la línea -->
                    <div v-else class="grid h-full w-full place-items-center">
                        <span class="text-6xl font-extrabold text-brand-700">{{ initialsOf(project.name) }}</span>
                    </div>
                </div>
            </div>
            <!-- Datos -->
            <div class="md:col-span-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 break-words">{{ project.name }}</h1>
                        <ProjectMetaBadges class="mt-2" :status="project.status" :visibility="project.visibility" />
                        <p v-if="project.tagline" class="mt-3 text-ink-700 break-words">{{ project.tagline }}</p>
                    </div>
                    <span v-if="project.version" class="gp-pill">{{ versionLabel(project.version) }}</span>
                </div>

                <!-- Progreso -->
                <div class="mt-5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-ink-900">Progreso</span>
                        <span class="font-semibold text-ink-900">{{ project.progress ?? 0 }} %</span>
                    </div>
                    <progress class="gp-progress mt-2" max="100" :value="project.progress ?? 0">{{ project.progress ?? 0 }} %</progress>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import ProjectMetaBadges from "./ProjectMetaBadges.vue";
import { initialsOf, versionLabel } from "@/utils/mapper";

const props = defineProps({
    project: { type: Object, required: true },
});

defineEmits(["change-cover"]);

// Para usar project.* en template sin liarnos con props.project
const project = computed(() => props.project);

// Si la imagen falla (404) mostramos placeholder
const coverFailed = ref(false);


// URL final a partir de project.project_image (de tu JSON)
const coverSrc = computed(() => {
    const img = props.project?.project_image;

    if (!img) return null;

    // URL absoluta
    if (/^https?:\/\//i.test(img)) return img;

    // public/ -> accesible por /<path>
    return img.startsWith("/") ? img : `/${img}`;
});

// si cambia el project_image, resetea el estado de error
watch(
    () => props.project?.project_image,
    () => {
        coverFailed.value = false;
    }
);
</script>
