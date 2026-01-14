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
            <p class="mt-1 text-sm text-slate-600">En demo: preview local.</p>

            <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="aspect-video overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <img v-if="imagePreview" :src="imagePreview" class="h-full w-full object-cover" alt="" />
                    <div v-else class="flex h-full items-center justify-center text-sm text-slate-500">
                        Sin imagen
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <input ref="file" type="file" accept="image/*" class="hidden" @change="onPickImage" />
                    <button type="button" @click="file.click()"
                        class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-medium text-white hover:bg-slate-800">
                        Subir imagen
                    </button>
                    <button type="button" @click="removeImage" :disabled="!imagePreview"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-50">
                        Borrar
                    </button>
                </div>

                <p class="mt-3 text-xs text-slate-500">
                    Nota: si ya tienes una ruta (images/...), se mostrará tal cual.
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";

const model = defineModel({ type: Object, required: true });
const emit = defineEmits(["removeImage"]);

const file = ref(null);
const localPreview = ref("");

const imagePreview = computed(() => localPreview.value || model.value.project_image || "");

function onPickImage(e) {
    const f = e.target.files?.[0];
    if (!f) return;
    localPreview.value = URL.createObjectURL(f);
    // si quieres guardar “algo” en el modelo:
    model.value.project_image = localPreview.value;
}

function removeImage() {
    localPreview.value = "";
    model.value.project_image = "";
    emit("removeImage");
}
</script>
