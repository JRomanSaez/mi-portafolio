<template>
    <div>
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-ink-900">{{ title }}</h2>
                <p class="mt-1 text-sm text-ink-500">Elige uno de la lista para editarlo. Los cambios se guardan con «Guardar cambios».</p>
            </div>
            <button type="button" class="gp-btn gp-btn--sm gp-btn-primary" @click="add">
                <UiIcon name="plus" /> {{ addLabel }}
            </button>
        </div>

        <div v-if="items.length" class="mt-5 grid gap-4 lg:grid-cols-5">
            <div class="lg:col-span-2">
                <label class="relative block">
                    <span class="sr-only">Buscar</span>
                    <UiIcon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" />
                    <input v-model="query" type="search" class="gp-input pl-9" placeholder="Buscar…" />
                </label>
                <ul class="gp-card gp-feature-list mt-3" role="listbox" :aria-label="title">
                    <li v-for="item in visible" :key="keyOf(item)" role="option" :aria-selected="keyOf(item) === selectedKey"
                        class="gp-feature-item" @click="select(item)">
                        <slot name="item" :item="item" />
                    </li>
                    <li v-if="!visible.length" class="p-4 text-sm text-ink-500">Nada coincide con «{{ query }}».</li>
                </ul>
            </div>

            <div v-if="selected" class="gp-card p-5 lg:col-span-3">
                <slot name="detail" :item="selected" />
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-ink-100 pt-4">
                    <p class="text-sm text-ink-500"><slot name="footer" :item="selected" /></p>
                    <button type="button" class="gp-btn gp-btn--sm gp-btn-danger" @click="remove(selected)">
                        <UiIcon name="trash" /> Borrar
                    </button>
                </div>
            </div>
        </div>

        <div v-else class="gp-card mt-5 border-dashed p-8 text-center">
            <p class="font-semibold text-ink-900">{{ emptyTitle }}</p>
            <p class="mt-1 text-sm text-ink-500">{{ emptyText }}</p>
        </div>
    </div>
</template>

<script setup>
/**
 * Editor de una lista del proyecto en dos columnas: lista con buscador y, al lado, el formulario del elegido
 * (uno cada vez, sin desplazarse por todos). Cada editor pone cómo se ve una fila (#item), el formulario
 * (#detail) y una nota al pie (#footer).
 */
import { computed, ref } from "vue";
import UiIcon from "@/views/components/icons/UiIcon.vue";

const items = defineModel({ type: Array, required: true });
const props = defineProps({
    title: { type: String, required: true },
    addLabel: { type: String, required: true },
    emptyTitle: { type: String, required: true },
    emptyText: { type: String, default: "" },
    /** Crea un elemento nuevo (con temp_id). */
    create: { type: Function, required: true },
    /** Texto en el que busca el buscador. */
    searchText: { type: Function, required: true },
    /** Pregunta antes de borrar; devuelve el texto de confirmación. */
    confirmText: { type: Function, required: true },
});

const keyOf = (item) => item.id ?? item.temp_id;
const query = ref("");
const selectedKey = ref(items.value[0] ? keyOf(items.value[0]) : null);

const visible = computed(() => {
    const q = query.value.trim().toLowerCase();
    return items.value.filter((item) => !q || props.searchText(item).toLowerCase().includes(q));
});
const selected = computed(() => items.value.find((item) => keyOf(item) === selectedKey.value) ?? items.value[0] ?? null);

function select(item) {
    selectedKey.value = keyOf(item);
}

function add() {
    const item = props.create();
    items.value.unshift(item);
    query.value = "";
    select(item);
}

function remove(item) {
    if (!confirm(props.confirmText(item))) return;
    const i = items.value.findIndex((x) => keyOf(x) === keyOf(item));
    items.value.splice(i, 1);
    const next = items.value[Math.min(i, items.value.length - 1)];
    selectedKey.value = next ? keyOf(next) : null;
}
</script>
