<template>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div
                class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-3 py-1 text-xs font-medium text-white">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                {{ mode === "create" ? "Nuevo proyecto" : "Editor de proyecto" }}
            </div>

            <h1 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
                {{ project.name || "Sin título" }}
            </h1>

            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                Edita overview, hitos, demos e infraestructura.
            </p>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span
                    class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700">
                    {{ project.visibility === "public" ? "Público" : "Privado" }}
                </span>
                <span
                    class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700">
                    v{{ project.version || "0.0.0" }}
                </span>
                <span
                    class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700">
                    Progreso: {{ project.progress ?? 0 }}%
                </span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <router-link v-if="project?.slug" :to="{ name: 'projects.show', params: { slug: project.slug } }"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-900 hover:bg-slate-50">
                Ver
            </router-link>

            <button type="button" @click="$emit('save')"
                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                Guardar cambios
                <span v-if="isDirty" class="ml-2 inline-block h-2 w-2 rounded-full bg-amber-400 align-middle"></span>
            </button>

            <button type="button" @click="$emit('delete')"
                class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100">
                Eliminar
            </button>
        </div>
    </div>
</template>

<script setup>
defineProps({
    mode: String,
    project: Object,
    isDirty: Boolean,
});
defineEmits(["save", "reset", "delete"]);
</script>
