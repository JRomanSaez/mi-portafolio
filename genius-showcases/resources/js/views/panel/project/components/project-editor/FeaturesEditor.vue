<script setup>
import { ref, computed } from "vue";
import { optionsFrom, FEATURE_STATUS, IMPACT } from "@/utils/mapper";


const statusFilter = ref("all");

const statusOptions = computed(() => optionsFrom(FEATURE_STATUS));
const impactOptions = computed(() => optionsFrom(IMPACT));

const items = defineModel({ type: Array, required: true });

const visibleItems = computed(() => {
    if (statusFilter.value === "all") {
        return items.value;
    }
    return items.value.filter(f => f.status === statusFilter.value);
});

function add() {
    // Poner el filtro add cuando se pulsa + añadir feature
    statusFilter.value = "all";
    items.value.push({
        id: null, // IMPORTANTÍSIMO: id real solo cuando existe en BD
        temp_id: crypto.randomUUID?.() || String(Date.now()),
        title: "",
        description: "",
        status: "planned",
        modules: "",
        example_url: "",
        impact: "medium",
        is_featured: false
    })
}

function remove(item) {
    // borra por id si existe, si no por temp_id
    if (item.id) items.value = items.value.filter(f => f.id !== item.id);
    else items.value = items.value.filter(f => f.temp_id !== item.temp_id);
}

</script>

<template>
    <div>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Features</h2>
                <p class="mt-1 text-sm text-slate-600">Crea, edita y elimina features del proyecto.</p>
            </div>

            <button type="button" @click="add()"
                class="rounded-xl bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-800 cursor-pointer">
                + Añadir feature
            </button>
        </div>

        <!-- filtro opcional -->
        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="sm:col-span-1">
                <label class="text-xs font-semibold text-slate-600">Filtrar por estado</label>
                <select v-model="statusFilter"
                    class="mt-1 w-full appearance-none rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                    <option value="all">Todos</option>
                    <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                        {{ opt.label }}
                    </option>
                </select>
            </div>
        </div>

        <div class="mt-6 grid gap-3">
            <div v-for="f in visibleItems" :key="f.id ?? f.temp_id"
                class="rounded-2xl border border-slate-200 bg-white p-4">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div class="w-full">
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                            <!-- Title -->
                            <div class="sm:col-span-2 lg:col-span-4">
                                <label class="text-xs font-medium text-slate-600">Título</label>
                                <input v-model="f.title" type="text"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                            </div>

                            <!-- Featured -->
                            <div class="sm:col-span-1 lg:col-span-1">
                                <label class="text-xs font-medium text-slate-600">Destacada</label>
                                <div class="mt-2 flex items-center gap-2">
                                    <input v-model="f.is_featured" type="checkbox"
                                        class="h-4 w-4 rounded border-slate-300" />
                                    <span class="text-sm text-slate-700">Sí</span>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="sm:col-span-2 lg:col-span-6">
                                <label class="text-xs font-medium text-slate-600">Descripción</label>
                                <textarea v-model="f.description" rows="2"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200"></textarea>
                            </div>

                            <!-- Status -->
                            <div class="sm:col-span-1 lg:col-span-2">
                                <label class="text-xs font-semibold text-slate-600">Estado</label>
                                <select v-model="f.status"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                                    <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                                        {{ opt.label }}
                                    </option>
                                </select>
                            </div>

                            <!-- Impact -->
                            <div class="sm:col-span-1 lg:col-span-2">
                                <label class="text-xs font-semibold text-slate-600">Impacto</label>
                                <select v-model="f.impact"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                                    <option v-for="opt in impactOptions" :key="opt.value" :value="opt.value">
                                        {{ opt.label }}
                                    </option>
                                </select>
                            </div>

                            <!-- Example URL -->
                            <div class="sm:col-span-2 lg:col-span-2">
                                <label class="text-xs font-medium text-slate-600">URL ejemplo</label>
                                <input v-model="f.example_url" type="url" placeholder="https://..."
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                            </div>

                            <!-- Modules -->
                            <div class="sm:col-span-2 lg:col-span-6">
                                <label class="text-xs font-medium text-slate-600">Módulos (separados por comas)</label>
                                <input v-model="f.modules" type="text" placeholder="crm, erp, cotizaciones..."
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" @click="remove(f)"
                            class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700 hover:bg-rose-100 cursor-pointer">
                            Borrar
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="items.length === 0" class="rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                <p class="text-sm font-medium text-slate-900">Sin features</p>
                <p class="mt-1 text-sm text-slate-600">Añade tu primera feature para definir el alcance.</p>
            </div>
        </div>
    </div>
</template>