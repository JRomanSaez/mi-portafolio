<template>
    <div class="sticky top-0 z-40 -mx-4 border-b border-slate-200 bg-white/90 px-4 py-4 backdrop-blur">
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

                <button type="button" @click="onSave" :disabled="saving" :class="[
                    'rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white transition',
                    'hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-60',
                    isDirty && !saving
                        ? 'shadow-[0_0_0_3px_rgba(251,191,36,0.35)] cursor-pointer'
                        : 'shadow-sm'
                ]">
                    Guardar cambios
                    <span v-if="isDirty && !saving"
                        class="ml-2 inline-block h-2 w-2 rounded-full bg-amber-400 align-middle" />
                </button>


                <button type="button" @click="$emit('delete')"
                    class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100">
                    Eliminar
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
