<template>
    <div class="space-y-6">
        <!-- Header + Controls -->
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Features</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Funcionalidades del producto, estado y módulos. Filtra y busca.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Counters -->
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span class="text-slate-500">Total</span>
                    <span class="ml-2 font-semibold text-slate-900">{{ filteredFeatures.length }}</span>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span class="text-slate-500">Done</span>
                    <span class="ml-2 font-semibold text-emerald-700">{{ count.done }}</span>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span class="text-slate-500">Building</span>
                    <span class="ml-2 font-semibold text-amber-700">{{ count.building }}</span>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span class="text-slate-500">Planned</span>
                    <span class="ml-2 font-semibold text-slate-700">{{ count.planned }}</span>
                </div>
            </div>
        </div>

        <!-- Filters row -->
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="grid grid-cols-1 gap-3 lg:grid-cols-12 lg:items-center">
                <!-- Search -->
                <div class="lg:col-span-5">
                    <label class="text-xs font-semibold text-slate-600">Buscar</label>
                    <div class="mt-1 relative">
                        <input
                            v-model="query"
                            type="text"
                            placeholder="Ej: carrito, checkout, cupones…"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300"
                        />
                        <button
                            v-if="query"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-100"
                            @click="query = ''"
                            type="button"
                        >
                            Limpiar
                        </button>
                    </div>
                </div>

                <!-- Status filter -->
                <div class="lg:col-span-3">
                    <label class="text-xs font-semibold text-slate-600">Estado</label>
                    <select
                        v-model="status"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="all">Todos</option>
                        <option value="done">done</option>
                        <option value="building">building</option>
                        <option value="planned">planned</option>
                    </select>
                </div>

                <!-- Module filter -->
                <div class="lg:col-span-3">
                    <label class="text-xs font-semibold text-slate-600">Módulo</label>
                    <select
                        v-model="module"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="all">Todos</option>
                        <option v-for="m in availableModules" :key="m" :value="m">
                            {{ m }}
                        </option>
                    </select>
                </div>

                <!-- Sort -->
                <div class="lg:col-span-1">
                    <label class="text-xs font-semibold text-slate-600">Orden</label>
                    <select
                        v-model="sort"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-2 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="order">#</option>
                        <option value="status">estado</option>
                        <option value="title">título</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                <button
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                    @click="resetFilters"
                    type="button"
                >
                    Reset
                </button>
            </div>
        </div>

        <!-- All features grid -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Todas las features</h3>
                <div class="text-xs text-slate-500">Mostrando {{ filteredFeatures.length }}</div>
            </div>

            <div v-if="filteredFeatures.length" class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
                <FeatureCard v-for="f in filteredFeatures" :key="f.id" :feature="f" />
            </div>

            <div v-else class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center">
                <div class="text-sm font-semibold text-slate-900">No hay resultados</div>
                <div class="mt-1 text-sm text-slate-600">
                    Prueba a cambiar filtros o buscar por otra palabra.
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import FeatureCard from "../features/FeatureCard.vue";

const props = defineProps({
    project: { type: Object, required: true },
});

const query = ref("");
const status = ref("all");
const module = ref("all");
const sort = ref("order");

const allFeatures = computed(() => props.project.features || []);

const availableModules = computed(() => {
    const set = new Set();
    allFeatures.value.forEach((f) => (f.modules || []).forEach((m) => set.add(m)));
    return Array.from(set).sort((a, b) => a.localeCompare(b));
});

const filteredFeatures = computed(() => {
    let list = [...allFeatures.value];

    if (status.value !== "all") {
        list = list.filter((f) => f.status === status.value);
    }

    if (module.value !== "all") {
        list = list.filter((f) => (f.modules || []).includes(module.value));
    }

    if (query.value.trim()) {
        const q = query.value.trim().toLowerCase();
        list = list.filter((f) => {
            const hay = `${f.title ?? ""} ${f.description ?? ""} ${(f.modules || []).join(" ")}`.toLowerCase();
            return hay.includes(q);
        });
    }

    list.sort((a, b) => {
        if (sort.value === "title") return String(a.title).localeCompare(String(b.title));
        if (sort.value === "status") return String(a.status).localeCompare(String(b.status));
        return (a.order ?? 9999) - (b.order ?? 9999);
    });

    return list;
});

const count = computed(() => {
    const base = { done: 0, building: 0, planned: 0 };
    filteredFeatures.value.forEach((f) => {
        if (f.status === "done") base.done++;
        else if (f.status === "building") base.building++;
        else if (f.status === "planned") base.planned++;
    });
    return base;
});

function resetFilters() {
    query.value = "";
    status.value = "all";
    module.value = "all";
    sort.value = "order";
}
</script>
