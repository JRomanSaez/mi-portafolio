<template>
    <div>
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-ink-900">Funcionalidades</h2>
                <p class="mt-1 text-sm text-ink-500">Elige una de la lista para editarla. Los cambios se guardan con «Guardar cambios».</p>
            </div>
            <button type="button" class="gp-btn gp-btn--sm gp-btn-primary" @click="add">
                <UiIcon name="plus" /> Añadir funcionalidad
            </button>
        </div>

        <div v-if="items.length" class="mt-5 grid gap-4 lg:grid-cols-5">
            <!-- Lista -->
            <div class="lg:col-span-2">
                <label class="relative block">
                    <span class="sr-only">Buscar funcionalidades</span>
                    <UiIcon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" />
                    <input v-model="query" type="search" class="gp-input pl-9" placeholder="Buscar…" />
                </label>
                <ul class="gp-card gp-feature-list mt-3" role="listbox" aria-label="Funcionalidades">
                    <li v-for="f in visible" :key="keyOf(f)" role="option" :aria-selected="keyOf(f) === selectedKey"
                        class="gp-feature-item" @click="select(f)">
                        <span class="min-w-0">
                            <span class="flex items-center gap-1.5 font-semibold text-ink-900">
                                <span v-if="f.is_featured" class="text-brand-600" aria-label="Destacada">★</span>
                                <span class="truncate" :class="{ 'text-ink-500 italic': !f.title }">{{ f.title || 'Sin título' }}</span>
                            </span>
                            <span class="mt-0.5 block truncate text-xs text-ink-500">
                                {{ labelOf(FEATURE_STATUS, f.status) }}<template v-if="!f.id"> · sin guardar</template>
                            </span>
                        </span>
                        <span class="gp-impact" :data-impact="f.impact" :title="labelOf(IMPACT, f.impact)"></span>
                    </li>
                    <li v-if="!visible.length" class="p-4 text-sm text-ink-500">Ninguna coincide con «{{ query }}».</li>
                </ul>
            </div>

            <!-- Formulario de la elegida -->
            <div v-if="selected" class="gp-card p-5 lg:col-span-3">
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="sm:col-span-2">
                        <span class="text-xs font-semibold text-ink-700">Título</span>
                        <input v-model="selected.title" type="text" maxlength="255" class="gp-input mt-1" placeholder="Ej.: Búsqueda por precio" />
                    </label>
                    <label class="sm:col-span-2">
                        <span class="text-xs font-semibold text-ink-700">Descripción</span>
                        <textarea v-model="selected.description" rows="5" class="gp-input mt-1"
                            placeholder="Qué hace, para quién y por qué importa."></textarea>
                    </label>
                    <label>
                        <span class="text-xs font-semibold text-ink-700">Tipo</span>
                        <select v-model="selected.status" class="gp-input mt-1">
                            <option v-for="opt in typeOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                        </select>
                    </label>
                    <label>
                        <span class="text-xs font-semibold text-ink-700">Impacto</span>
                        <select v-model="selected.impact" class="gp-input mt-1">
                            <option v-for="opt in impactOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                        </select>
                    </label>

                    <div class="sm:col-span-2">
                        <span class="text-xs font-semibold text-ink-700">Módulos</span>
                        <div class="gp-input mt-1 flex flex-wrap items-center gap-2">
                            <span v-for="m in selectedModules" :key="m" class="gp-pill gap-1">
                                {{ m }}
                                <button type="button" class="text-ink-500 hover:text-red-700" :aria-label="`Quitar ${m}`" @click="removeModule(m)">×</button>
                            </span>
                            <input v-model="moduleDraft" type="text" class="min-w-32 flex-1 border-0 p-0 text-[15px] focus:outline-none"
                                placeholder="Escribe y pulsa Intro" aria-label="Añadir módulo"
                                @keydown.enter.prevent="addModule" @keydown="onModuleKey" @blur="addModule" />
                        </div>
                    </div>

                    <label class="sm:col-span-2">
                        <span class="text-xs font-semibold text-ink-700">URL de ejemplo (opcional)</span>
                        <input v-model="selected.example_url" type="url" class="gp-input mt-1" placeholder="https://…" />
                    </label>

                    <label class="flex items-center gap-2 sm:col-span-2">
                        <input v-model="selected.is_featured" type="checkbox" class="h-4 w-4" />
                        <span class="text-sm text-ink-700">Destacada (sale la primera, con ★)</span>
                    </label>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-ink-100 pt-4">
                    <p class="text-sm text-ink-500">
                        <template v-if="demoCount">{{ demoCount }} {{ demoCount === 1 ? 'demo asociada' : 'demos asociadas' }} (pestaña Demos)</template>
                        <template v-else>Sin demos asociadas</template>
                    </p>
                    <button type="button" class="gp-btn gp-btn--sm gp-btn-danger" @click="remove(selected)">
                        <UiIcon name="trash" /> Borrar funcionalidad
                    </button>
                </div>
            </div>
        </div>

        <div v-else class="gp-card mt-5 border-dashed p-8 text-center">
            <p class="font-semibold text-ink-900">Sin funcionalidades</p>
            <p class="mt-1 text-sm text-ink-500">Añade la primera para contar qué hace tu proyecto.</p>
        </div>
    </div>
</template>

<script setup>
/**
 * Editor de funcionalidades: lista compacta con buscador y, al lado, el formulario de la elegida (una cada vez,
 * sin desplazarse por todas). Los módulos se editan como pastillas.
 */
import { computed, ref } from "vue";
import { uniqueId } from "@/utils/id";
import { FEATURE_STATUS, IMPACT, labelOf, optionsFrom } from "@/utils/mapper";
import UiIcon from "@/views/components/icons/UiIcon.vue";

const items = defineModel({ type: Array, required: true });
const props = defineProps({
    /** Demos del proyecto, para decir cuántas ilustran cada funcionalidad. */
    demos: { type: Array, default: () => [] },
});

const typeOptions = optionsFrom(FEATURE_STATUS);
const impactOptions = optionsFrom(IMPACT);

const query = ref("");
const moduleDraft = ref("");
const keyOf = (f) => f.id ?? f.temp_id;
const selectedKey = ref(items.value[0] ? keyOf(items.value[0]) : null);

const visible = computed(() => {
    const q = query.value.trim().toLowerCase();
    return items.value.filter((f) => !q || `${f.title ?? ""} ${f.description ?? ""}`.toLowerCase().includes(q));
});
const selected = computed(() => items.value.find((f) => keyOf(f) === selectedKey.value) ?? items.value[0] ?? null);

// La API devuelve los módulos como lista; los antiguos pueden venir como texto separado por comas.
const selectedModules = computed(() => {
    const m = selected.value?.modules;
    return Array.isArray(m) ? m : String(m ?? "").split(",").map((s) => s.trim()).filter(Boolean);
});
const demoCount = computed(() => props.demos.filter((d) => d.feature_id && d.feature_id === selected.value?.id).length);

function select(f) {
    selectedKey.value = keyOf(f);
    moduleDraft.value = "";
}

function add() {
    const feature = { id: null, temp_id: uniqueId(), title: "", description: "", status: "core", modules: [], example_url: "", impact: "medium", is_featured: false };
    items.value.unshift(feature);
    query.value = "";
    select(feature);
}

function remove(f) {
    const linked = props.demos.filter((d) => d.feature_id && d.feature_id === f.id).length;
    const warning = linked ? ` Sus ${linked} demo(s) seguirán en la pestaña Demos, sin funcionalidad.` : "";
    if (!confirm(`¿Borrar «${f.title || "Sin título"}»? Se aplica al guardar.${warning}`)) return;
    const i = items.value.findIndex((x) => keyOf(x) === keyOf(f));
    items.value.splice(i, 1);
    const next = items.value[Math.min(i, items.value.length - 1)];
    selectedKey.value = next ? keyOf(next) : null;
}

function addModule() {
    const value = moduleDraft.value.replace(/,/g, "").trim();
    if (value && !selectedModules.value.includes(value)) selected.value.modules = [...selectedModules.value, value];
    moduleDraft.value = "";
}

function onModuleKey(e) {
    if (e.key === ",") {
        e.preventDefault();
        addModule();
    } else if (e.key === "Backspace" && !moduleDraft.value && selectedModules.value.length) {
        removeModule(selectedModules.value.at(-1));
    }
}

function removeModule(m) {
    selected.value.modules = selectedModules.value.filter((x) => x !== m);
}
</script>
