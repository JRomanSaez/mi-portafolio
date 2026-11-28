<template>
    <ListDetailEditor v-model="items" title="Funcionalidades" add-label="Añadir funcionalidad"
        empty-title="Sin funcionalidades" empty-text="Añade la primera para contar qué hace tu proyecto."
        :create="create" :search-text="(f) => `${f.title ?? ''} ${f.description ?? ''}`" :confirm-text="confirmText">
        <template #item="{ item: f }">
            <span class="min-w-0">
                <span class="flex items-center gap-1.5 font-semibold text-ink-900">
                    <span v-if="f.is_featured" class="text-brand-600" aria-label="Destacada">★</span>
                    <span class="truncate" :class="{ 'italic text-ink-500': !f.title }">{{ f.title || 'Sin título' }}</span>
                </span>
                <span class="mt-0.5 block truncate text-xs text-ink-500">
                    {{ labelOf(FEATURE_STATUS, f.status) }}<template v-if="!f.id"> · sin guardar</template>
                </span>
            </span>
            <span class="gp-impact" :data-impact="f.impact" :title="labelOf(IMPACT, f.impact)"></span>
        </template>

        <template #detail="{ item: f }">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="sm:col-span-2">
                    <span class="text-xs font-semibold text-ink-700">Título</span>
                    <input v-model="f.title" type="text" maxlength="255" class="gp-input mt-1" placeholder="Ej.: Búsqueda por precio" />
                </label>
                <label class="sm:col-span-2">
                    <span class="text-xs font-semibold text-ink-700">Descripción</span>
                    <textarea v-model="f.description" rows="5" class="gp-input mt-1" placeholder="Qué hace, para quién y por qué importa."></textarea>
                </label>
                <label>
                    <span class="text-xs font-semibold text-ink-700">Tipo</span>
                    <select v-model="f.status" class="gp-input mt-1">
                        <option v-for="opt in typeOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                </label>
                <label>
                    <span class="text-xs font-semibold text-ink-700">Impacto</span>
                    <select v-model="f.impact" class="gp-input mt-1">
                        <option v-for="opt in impactOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                </label>
                <div class="sm:col-span-2">
                    <span class="text-xs font-semibold text-ink-700">Módulos</span>
                    <div class="gp-input mt-1 flex flex-wrap items-center gap-2">
                        <span v-for="m in modulesOf(f)" :key="m" class="gp-pill gap-1">
                            {{ m }}
                            <button type="button" class="text-ink-500 hover:text-red-700" :aria-label="`Quitar ${m}`" @click="removeModule(f, m)">×</button>
                        </span>
                        <input v-model="moduleDraft" type="text" class="min-w-32 flex-1 border-0 p-0 text-[15px] focus:outline-none"
                            placeholder="Escribe y pulsa Intro" aria-label="Añadir módulo"
                            @keydown.enter.prevent="addModule(f)" @keydown="onModuleKey($event, f)" @blur="addModule(f)" />
                    </div>
                </div>
                <label class="sm:col-span-2">
                    <span class="text-xs font-semibold text-ink-700">URL de ejemplo (opcional)</span>
                    <input v-model="f.example_url" type="url" class="gp-input mt-1" placeholder="https://…" />
                </label>
                <label class="flex items-center gap-2 sm:col-span-2">
                    <input v-model="f.is_featured" type="checkbox" class="h-4 w-4" />
                    <span class="text-sm text-ink-700">Destacada (sale la primera, con ★)</span>
                </label>
            </div>
        </template>

        <template #footer="{ item: f }">
            <template v-if="demoCount(f)">{{ demoCount(f) }} {{ demoCount(f) === 1 ? 'demo asociada' : 'demos asociadas' }} (pestaña Demos)</template>
            <template v-else>Sin demos asociadas</template>
        </template>
    </ListDetailEditor>
</template>

<script setup>
/**
 * Editor de funcionalidades: título, descripción, tipo, impacto, módulos (como pastillas), ejemplo y destacada.
 */
import { ref } from "vue";
import { uniqueId } from "@/utils/id";
import { FEATURE_STATUS, IMPACT, labelOf, optionsFrom } from "@/utils/mapper";
import ListDetailEditor from "./ListDetailEditor.vue";

const items = defineModel({ type: Array, required: true });
const props = defineProps({
    /** Demos del proyecto, para decir cuántas ilustran cada funcionalidad. */
    demos: { type: Array, default: () => [] },
});

const typeOptions = optionsFrom(FEATURE_STATUS);
const impactOptions = optionsFrom(IMPACT);
const moduleDraft = ref("");

const create = () => ({ id: null, temp_id: uniqueId(), title: "", description: "", status: "core", modules: [], example_url: "", impact: "medium", is_featured: false });
const demoCount = (f) => props.demos.filter((d) => d.feature_id && d.feature_id === f.id).length;

function confirmText(f) {
    const linked = demoCount(f);
    return `¿Borrar «${f.title || "Sin título"}»? Se aplica al guardar.` + (linked ? ` Sus ${linked} demo(s) seguirán en la pestaña Demos, sin funcionalidad.` : "");
}

// La API devuelve los módulos como lista; los antiguos pueden venir como texto separado por comas.
const modulesOf = (f) => (Array.isArray(f.modules) ? f.modules : String(f.modules ?? "").split(",").map((s) => s.trim()).filter(Boolean));

function addModule(f) {
    const value = moduleDraft.value.replace(/,/g, "").trim();
    if (value && !modulesOf(f).includes(value)) f.modules = [...modulesOf(f), value];
    moduleDraft.value = "";
}

function onModuleKey(e, f) {
    if (e.key === ",") {
        e.preventDefault();
        addModule(f);
    } else if (e.key === "Backspace" && !moduleDraft.value && modulesOf(f).length) {
        removeModule(f, modulesOf(f).at(-1));
    }
}

function removeModule(f, m) {
    f.modules = modulesOf(f).filter((x) => x !== m);
}
</script>
