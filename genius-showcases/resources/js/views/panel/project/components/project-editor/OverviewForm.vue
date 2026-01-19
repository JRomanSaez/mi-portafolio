<template>
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Left: form -->
        <div class="lg:col-span-2">
            <h2 class="text-base font-semibold text-slate-900">Overview</h2>
            <p class="mt-1 text-sm text-slate-600">Datos básicos del proyecto.</p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-900">Nombre</label>
                    <input v-model="model.name" type="text"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Slug</label>
                    <input v-model="model.slug" type="text"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Versión</label>
                    <input v-model="model.version" type="text"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                </div>

                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-900">Tagline</label>
                    <input v-model="model.tagline" type="text"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                </div>

                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-900">Descripción</label>
                    <textarea v-model="model.description" rows="6"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200"></textarea>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Estado</label>
                    <select v-model="model.status"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200">
                        <option value="planned">planned</option>
                        <option value="building">building</option>
                        <option value="done">done</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Visibilidad</label>
                    <select v-model="model.visibility"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200">
                        <option value="private">private</option>
                        <option value="public">public</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-900">Progreso (0-100)</label>
                    <div class="mt-1 flex items-center gap-3">
                        <input v-model.number="model.progress" type="range" min="0" max="100" class="w-full" />
                        <span class="w-12 text-right text-sm font-semibold text-slate-900">
                            {{ model.progress ?? 0 }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: image -->
        <div>
            <h3 class="text-sm font-semibold text-slate-900">Imagen del proyecto</h3>
            <p class="mt-1 text-sm text-slate-600">
                Previsualiza al momento y (si el proyecto ya existe) se sube a servidor.
            </p>

            <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="aspect-video overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <img v-if="imagePreview" :src="imagePreview" class="h-full w-full object-cover" alt="" />
                    <div v-else class="flex h-full items-center justify-center text-sm text-slate-500">
                        Sin imagen
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="onPickImage" />

                    <button type="button" @click="openFilePicker"
                        class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-medium text-white hover:bg-slate-800">
                        Subir imagen
                    </button>

                    <button type="button" @click="removeImage" :disabled="!imagePreview || busy"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-50">
                        Borrar
                    </button>

                    <span v-if="busy" class="text-xs font-medium text-slate-500">Procesando…</span>
                </div>

                <p v-if="!model.slug" class="mt-3 text-xs text-amber-700">
                    Nota: para guardar la imagen en el servidor primero debes crear/guardar el proyecto (necesitas
                    slug).
                </p>

                <p v-else class="mt-3 text-xs text-slate-500">
                    Se guardará como imagen del proyecto y se servirá desde storage.
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useProjectsStore } from "@/stores/projects";

const model = defineModel({ type: Object, required: true });
const store = useProjectsStore();

const fileInput = ref(null);
const localPreview = ref("");
const busy = ref(false);

const imagePreview = computed(() => localPreview.value || model.value.project_image || "");

function openFilePicker() {
    fileInput.value?.click();
}

async function onPickImage(e) {
    const f = e.target.files?.[0];
    if (!f) return;

    // Preview local inmediato
    localPreview.value = URL.createObjectURL(f);

    // Si no hay slug, no se puede subir aún
    if (!model.value.slug) {
        // dejamos preview y listo; se subirá cuando ya exista slug (tras guardar)
        return;
    }

    try {
        busy.value = true;

        // sube mediante store (que llama a api.js)
        const res = await store.uploadEditorImage(f);

        // Guardar url devuelta en el modelo (para que se vea en listas/público)
        model.value.project_image = res.url;

        // Ya no necesitamos preview local
        localPreview.value = "";
    } finally {
        busy.value = false;
        // reset input para poder elegir el mismo archivo otra vez si quieres
        e.target.value = "";
    }
}

async function removeImage() {
    try {
        busy.value = true;

        // Si solo era preview local
        localPreview.value = "";

        // Si hay imagen en servidor, bórrala
        if (model.value.slug) {
            await store.deleteEditorImage();
        }

        model.value.project_image = "";
    } finally {
        busy.value = false;
    }
}
</script>
