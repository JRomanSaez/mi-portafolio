<template>
    <ListDetailEditor v-model="items" title="Hitos" add-label="Añadir hito"
        empty-title="Sin hitos" empty-text="Añade el primero para contar de dónde viene el proyecto y hacia dónde va."
        :create="create" :search-text="(m) => `${m.title ?? ''} ${m.description ?? ''}`"
        :confirm-text="(m) => `¿Borrar el hito «${m.title || 'Sin título'}»? Se aplica al guardar.`">
        <template #item="{ item: m }">
            <span class="min-w-0">
                <span class="block truncate font-semibold text-ink-900" :class="{ 'italic text-ink-500': !m.title }">{{ m.title || 'Sin título' }}</span>
                <span class="mt-0.5 block truncate text-xs text-ink-500">
                    {{ formatDay(m.target_date) || 'Sin fecha' }} · {{ labelOf(MILESTONE_STATUS, m.status) }}<template v-if="!m.id"> · sin guardar</template>
                </span>
            </span>
            <span class="gp-status-dot" :data-status="m.status" :title="labelOf(MILESTONE_STATUS, m.status)"></span>
        </template>

        <template #detail="{ item: m }">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="sm:col-span-2">
                    <span class="text-xs font-semibold text-ink-700">Título</span>
                    <input v-model="m.title" type="text" maxlength="255" class="gp-input mt-1" placeholder="Ej.: Lanzamiento de la versión 1" />
                </label>
                <label class="sm:col-span-2">
                    <span class="text-xs font-semibold text-ink-700">Descripción</span>
                    <textarea v-model="m.description" rows="4" class="gp-input mt-1" placeholder="Qué incluye este hito."></textarea>
                </label>
                <label>
                    <span class="text-xs font-semibold text-ink-700">Estado</span>
                    <select v-model="m.status" class="gp-input mt-1">
                        <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                </label>
                <label>
                    <span class="text-xs font-semibold text-ink-700">Fecha</span>
                    <input v-model="m.target_date" type="date" class="gp-input mt-1" />
                </label>
            </div>
        </template>

        <template #footer>En la ficha, los hitos salen en una línea de tiempo (pestaña Hitos).</template>
    </ListDetailEditor>
</template>

<script setup>
/**
 * Editor de hitos: título, descripción, estado y fecha (la fecha es la que ordena la línea de tiempo de la ficha).
 */
import { uniqueId } from "@/utils/id";
import { MILESTONE_STATUS, formatDay, labelOf, optionsFrom } from "@/utils/mapper";
import ListDetailEditor from "./ListDetailEditor.vue";

const items = defineModel({ type: Array, required: true });
const statusOptions = optionsFrom(MILESTONE_STATUS);

const create = () => ({ id: null, temp_id: uniqueId(), title: "", description: "", status: "planned", target_date: null, order: 0 });
</script>
