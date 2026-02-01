<script setup>
import { computed, ref, watch } from "vue";
import { useProjectsStore } from "@/stores/projects";
// opcional
import { toSlug } from "@/utils/slug";
import { labelOf, PROJECT_STATUS, VISIBILITY} from "@/utils/mapper";

const model = defineModel({ type: Object, required: true });
const props = defineProps({ mode: String, required: true });
const store = useProjectsStore();

// Mensaje simple
const slugMessage = ref("");
const slugMessageClass = ref("text-slate-500");

// Create mode
const createMode = computed(() => props.mode === "create");

// Imagen (igual que antes)
const fileInput = ref(null);
const localPreview = ref("");
const busy = ref(false);
const imagePreview = computed(() => localPreview.value || model.value.project_image || "");

// Debounce: espera un poco antes de llamar (evita 1 llamada por tecla)
let timer = null;

watch(
    () => model.value.slug,
    (value) => {
        // reset
        slugMessage.value = "";
        slugMessageClass.value = "text-slate-500";

        clearTimeout(timer);

        // vacío => no hacemos nada
        if (!value) return;

        // opcional: normalizar (si no quieres, quita estas 2 líneas)
        const slug = toSlug(value);
        if (slug !== value) model.value.slug = slug;

        // espera 300ms desde la última tecla
        timer = setTimeout(async () => {
            try {
                const res = await store.checkSlugAvailability(slug);

                if (res.available) {
                    slugMessage.value = `Disponible: ${slug}`;
                    slugMessageClass.value = "text-emerald-700";
                } else {
                    slugMessage.value = `No disponible: ${slug}`;
                    slugMessageClass.value = "text-rose-700";
                }
            } catch (e) {
                slugMessage.value = "Error comprobando el slug";
                slugMessageClass.value = "text-rose-700";
            }
        }, 300);
    }
);

function openFilePicker() {
    fileInput.value?.click();
}

async function onPickImage(e) {
    const f = e.target.files?.[0];
    if (!f) return;

    localPreview.value = URL.createObjectURL(f);

    if (!model.value.slug) return;

    try {
        busy.value = true;
        const res = await store.uploadEditorImage(f);
        model.value.project_image = res.url;
        localPreview.value = "";
    } finally {
        busy.value = false;
        e.target.value = "";
    }
}

async function removeImage() {
    try {
        busy.value = true;
        localPreview.value = "";

        if (model.value.slug) {
            await store.deleteEditorImage();
        }

        model.value.project_image = "";
    } finally {
        busy.value = false;
    }
}
</script>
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
                    <input v-model="model.slug" type="text" class="mt-1 w-full rounded-xl border 
                        border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200
                        disabled:bg-slate-100
                        disabled:text-slate-500
                        disabled:opacity-100
                        " 
                        :disabled="!createMode" :aria-disabled="!createMode" />

                    <!-- Mensaje simple -->
                    <p v-if="slugMessage && mode === 'create'" class="mt-1 text-xs" :class="slugMessageClass">
                        {{ slugMessage }}
                    </p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Versión</label>
                    <input v-model="model.version" type="text"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                </div>

                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-900">Tagline </label>
                    <span class="text-xs text-slate-500">(Frase corta y memorable)</span>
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
                        <option value="planned">{{ labelOf(PROJECT_STATUS, "planned") }}</option>
                        <option value="building">{{ labelOf(PROJECT_STATUS, "building") }}</option>
                        <option value="done">{{ labelOf(PROJECT_STATUS, "done") }}</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Visibilidad</label>
                    <select v-model="model.visibility"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200">
                        <option value="private">{{ labelOf(VISIBILITY, "private") }}</option>
                        <option value="public">{{ labelOf(VISIBILITY, "public") }}</option>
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

        <!-- Right: image (lo dejo tal cual lo tenías) -->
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
