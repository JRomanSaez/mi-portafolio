<script setup>
import { computed, onMounted } from "vue";
import { optionsFrom, MILESTONE_STATUS } from "@/utils/mapper";

const items = defineModel({ type: Array, required: true });
const statusOptions = computed(() => optionsFrom(MILESTONE_STATUS));

function normalize() {
    // garantiza que status exista y sea null si no viene (evita undefined)
    let changed = false

    for (const m of items.value || []) {
        if (!m.temp_id) { m.temp_id = crypto.randomUUID?.() || String(Date.now() + Math.random()); changed = true }
        if (m.status === undefined) { m.status = null; changed = true }
        if (m.description === undefined) { m.description = ""; changed = true }
        if (m.title === undefined) { m.title = ""; changed = true }
        if (m.target_date === undefined) { m.target_date = null; changed = true }
    }

    if (changed) items.value = items.value
}

onMounted(normalize);

function add() {
    items.value.unshift({
        id: null,
        temp_id: crypto.randomUUID?.() || String(Date.now()),
        title: "",
        description: "",
        status: "planned",       // ✅ null por defecto para que aparezca el placeholder
        target_date: null,
        order: items.value.length, // opcional
    });
}

function remove(item) {
    items.value = items.value.filter((m) =>
        item.id ? m.id !== item.id : m.temp_id !== item.temp_id
    );
}
</script>
<template>
    <div>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Hitos</h2>
                <p class="mt-1 text-sm text-slate-600">Crea, edita y elimina hitos del proyecto.</p>
            </div>

            <button type="button" @click="add()"
                class="rounded-xl bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer">
                + Añadir hito
            </button>
        </div>

        <div class="mt-6 grid gap-3">
            <div v-for="m in items" :key="m.id ?? m.temp_id" class="rounded-2xl border border-slate-200 bg-white p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="w-full">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="text-xs font-medium text-slate-600">Título</label>
                                <input v-model="m.title" type="text"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-xs font-medium text-slate-600">Descripción</label>
                                <textarea v-model="m.description" rows="2"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200"></textarea>
                            </div>

                            <!-- Status -->
                            <div class="sm:col-span-2">
                                <label class="text-xs font-semibold text-slate-600">Estado</label>

                                <select v-model="m.status"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                                    <!-- placeholder real: null -->
                                    <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                                        {{ opt.label }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" @click="remove(m)"
                            class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700 hover:bg-rose-100 cursor-pointer">
                            Borrar
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="items.length === 0" class="rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                <p class="text-sm font-medium text-slate-900">Sin hitos</p>
                <p class="mt-1 text-sm text-slate-600">Añade tu primer hito para organizar el roadmap.</p>
            </div>
        </div>
    </div>
</template>
