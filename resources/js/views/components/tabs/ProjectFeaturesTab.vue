<template>
    <div class="space-y-6">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-ink-900">Funcionalidades</h2>
                <p class="mt-1 text-sm text-ink-500">Qué hace el proyecto, de qué tipo es cada parte y en qué módulo vive.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="gp-pill">Total {{ allFeatures.length }}</span>
                <span v-for="(n, key) in countByType" :key="key" class="gp-pill" :class="badgeOf(FEATURE_STATUS, key)">
                    {{ labelOf(FEATURE_STATUS, key) }} {{ n }}
                </span>
            </div>
        </div>

        <!-- Filtros -->
        <div class="gp-card p-4">
            <div class="grid grid-cols-1 gap-3 lg:grid-cols-12 lg:items-end">
                <label class="lg:col-span-5">
                    <span class="text-sm font-semibold text-ink-700">Buscar</span>
                    <input v-model="query" type="search" placeholder="Ej.: carrito, búsqueda, copias…" class="gp-input mt-1" />
                </label>
                <label class="lg:col-span-3">
                    <span class="text-sm font-semibold text-ink-700">Tipo</span>
                    <select v-model="type" class="gp-input mt-1">
                        <option value="all">Todos</option>
                        <option v-for="opt in typeOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                </label>
                <label class="lg:col-span-3">
                    <span class="text-sm font-semibold text-ink-700">Módulo</span>
                    <select v-model="module" class="gp-input mt-1">
                        <option value="all">Todos</option>
                        <option v-for="m in availableModules" :key="m" :value="m">{{ m }}</option>
                    </select>
                </label>
                <div class="lg:col-span-1">
                    <button v-if="hasFilters" type="button" class="gp-btn gp-btn--sm gp-btn-secondary w-full" @click="resetFilters">
                        Quitar filtros
                    </button>
                </div>
            </div>
        </div>

        <p class="text-sm text-ink-500">Mostrando {{ filteredFeatures.length }} de {{ allFeatures.length }}</p>

        <div v-if="filteredFeatures.length" class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
            <FeatureCard v-for="f in filteredFeatures" :key="f.id" :feature="f" />
        </div>
        <div v-else class="gp-card p-6 text-center">
            <p class="font-semibold text-ink-900">No hay resultados</p>
            <p class="mt-1 text-sm text-ink-500">Prueba con otros filtros o con otra palabra.</p>
        </div>
    </div>
</template>

<script setup>
/**
 * Pestaña de funcionalidades de la ficha: recuento por tipo, búsqueda y filtros por tipo y módulo.
 * Las destacadas van primero.
 */
import { computed, ref } from "vue";
import FeatureCard from "../features/FeatureCard.vue";
import { FEATURE_STATUS, optionsFrom, labelOf, badgeOf } from "@/utils/mapper";

const props = defineProps({
    project: { type: Object, required: true },
});

const query = ref("");
const type = ref("all");
const module = ref("all");

const typeOptions = optionsFrom(FEATURE_STATUS);
const allFeatures = computed(() => props.project.features || []);
const hasFilters = computed(() => query.value.trim() !== "" || type.value !== "all" || module.value !== "all");

const availableModules = computed(() => {
    const set = new Set();
    allFeatures.value.forEach((f) => (f.modules || []).forEach((m) => set.add(m)));
    return Array.from(set).sort((a, b) => a.localeCompare(b));
});

const countByType = computed(() => {
    const counts = {};
    for (const f of allFeatures.value) if (f.status) counts[f.status] = (counts[f.status] ?? 0) + 1;
    return counts;
});

const filteredFeatures = computed(() => {
    const q = query.value.trim().toLowerCase();
    return allFeatures.value
        .filter((f) => type.value === "all" || f.status === type.value)
        .filter((f) => module.value === "all" || (f.modules || []).includes(module.value))
        .filter((f) => !q || `${f.title ?? ""} ${f.description ?? ""} ${(f.modules || []).join(" ")}`.toLowerCase().includes(q))
        .sort((a, b) => Number(b.is_featured) - Number(a.is_featured));
});

function resetFilters() {
    query.value = "";
    type.value = "all";
    module.value = "all";
}
</script>
