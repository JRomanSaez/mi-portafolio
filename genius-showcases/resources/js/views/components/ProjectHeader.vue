<template>
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <!-- accent bar -->
        <div class="absolute inset-x-0 top-0 h-1.5" :class="accentBarClass"></div>

        <div class="grid grid-cols-1 gap-4 p-5 md:grid-cols-12 md:gap-6">
            <!-- Cover -->
            <div class="md:col-span-5">
                <div
                    class="group relative aspect-[16/10] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                    <img v-if="coverSrc && !coverFailed" :src="coverSrc" alt="Project cover"
                        class="h-full w-full object-cover" @error="coverFailed = true" />

                    <div v-else class="h-full w-full p-5">
                        <div
                            class="flex h-full flex-col justify-between rounded-xl bg-gradient-to-br from-indigo-500/20 via-sky-500/10 to-emerald-500/10 p-5">
                            <div class="flex items-center gap-2">
                                <div class="grid h-10 w-10 place-items-center rounded-xl bg-white/80 shadow-sm">
                                    <span class="text-lg">🧩</span>
                                </div>
                                <div class="text-sm text-slate-600">Imagen del proyecto</div>
                            </div>

                            <div>
                                <div class="text-xl font-semibold text-slate-900">Cover placeholder</div>
                                <div class="mt-1 text-sm text-slate-600">
                                    Añade una imagen (aunque sea temporal) para dar identidad al panel.
                                </div>
                                <div v-if="coverSrc && coverFailed" class="mt-2 text-xs text-rose-600">
                                    No se pudo cargar la imagen: {{ coverSrc }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <button
                        class="absolute right-3 top-3 rounded-xl bg-white/90 px-3 py-2 text-xs font-semibold text-slate-800 shadow-sm ring-1 ring-slate-200 opacity-0 transition group-hover:opacity-100"
                        @click="$emit('change-cover')" type="button">
                        Cambiar cover
                    </button>
                </div>
            </div>

            <!-- Info -->
            <div class="md:col-span-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-semibold text-slate-900">
                                {{ project.name }}
                            </h1>

                            <ProjectMetaBadges :status="project.status" :visibility="project.visibility" />
                        </div>

                        <p class="mt-2 text-sm text-slate-600">
                            {{ project.tagline }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2">
                            <div class="text-xs text-slate-500">Versión</div>
                            <div class="text-sm font-semibold text-slate-900">{{ project.version }}</div>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2">
                            <div class="text-xs text-slate-500">Visibilidad</div>
                            <div class="text-sm font-semibold text-slate-900">{{ project.visibility }}</div>
                        </div>
                    </div>
                </div>

                <!-- Progress -->
                <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm font-semibold text-slate-900">Progreso</div>
                        <ProgressPill :value="project.progress" />
                    </div>

                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-600 via-sky-500 to-emerald-500"
                            :style="{ width: `${project.progress}%` }" />
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <button
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                            type="button">
                            Editar
                        </button>
                        <button
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                            type="button">
                            Roadmap
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import ProjectMetaBadges from "./ProjectMetaBadges.vue";
import ProgressPill from "./ProgressPill.vue";

const props = defineProps({
    project: { type: Object, required: true },
});

defineEmits(["change-cover"]);

// Para usar project.* en template sin liarnos con props.project
const project = computed(() => props.project);

// Si la imagen falla (404) mostramos placeholder
const coverFailed = ref(false);

// ✅ URL final a partir de project.project_image (de tu JSON)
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

const accentBarClass = computed(() => {
    switch (props.project.status) {
        case "done":
            return "bg-emerald-500";
        case "planned":
            return "bg-slate-400";
        default:
            return "bg-amber-500";
    }
});
</script>
