<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Logs</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Historial del proyecto: avances, decisiones, cambios, fixes y riesgos conocidos.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span class="text-slate-500">Total</span>
                    <span class="ml-2 font-semibold text-slate-900">{{ filtered.length }}</span>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span class="text-slate-500">Último</span>
                    <span class="ml-2 font-semibold text-slate-900">{{ latestDateLabel }}</span>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="grid grid-cols-1 gap-3 lg:grid-cols-12 lg:items-center">
                <!-- Search -->
                <div class="lg:col-span-6">
                    <label class="text-xs font-semibold text-slate-600">Buscar</label>
                    <div class="mt-1 relative">
                        <input v-model="query" type="text" placeholder="Ej: checkout, decisión, stock, persistencia…"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300" />
                        <button v-if="query"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-100"
                            @click="query = ''" type="button">
                            Limpiar
                        </button>
                    </div>
                </div>

                <!-- Type -->
                <div class="lg:col-span-3">
                    <label class="text-xs font-semibold text-slate-600">Tipo</label>
                    <select v-model="type"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                        <option value="all">Todos</option>
                        <option v-for="t in availableTypes" :key="t" :value="t">{{ t }}</option>
                    </select>
                </div>

                <!-- Scope -->
                <div class="lg:col-span-3">
                    <label class="text-xs font-semibold text-slate-600">Área</label>
                    <select v-model="scope"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                        <option value="all">Todas</option>
                        <option v-for="s in availableScopes" :key="s" :value="s">{{ s }}</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <button
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                    :class="onlyImportant ? 'ring-2 ring-slate-300' : ''" @click="onlyImportant = !onlyImportant"
                    type="button">
                    ⭐ Solo importantes
                </button>

                <button
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                    @click="resetFilters" type="button">
                    Reset
                </button>
            </div>
        </div>

        <!-- Timeline -->
        <div v-if="filtered.length" class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="relative">
                <!-- vertical line -->
                <div class="absolute left-[15px] top-0 h-full w-px bg-slate-200"></div>

                <div class="space-y-4">
                    <LogCard v-for="log in filtered" :key="log.id" :log="log" />
                </div>
            </div>
        </div>

        <!-- Empty -->
        <div v-else class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center">
            <div class="text-sm font-semibold text-slate-900">No hay logs</div>
            <div class="mt-1 text-sm text-slate-600">Prueba a cambiar filtros o buscar otra palabra.</div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import LogCard from "../logs/LogCard.vue";

const props = defineProps({
    project: { type: Object, required: true },
});

const query = ref("");
const type = ref("all");
const scope = ref("all");
const onlyImportant = ref(false);

// ✅ Aquí leemos el nuevo array unificado
const logs = computed(() => props.project.logs || []);

const availableTypes = computed(() => {
    const set = new Set();
    logs.value.forEach((l) => l?.type && set.add(l.type));
    return Array.from(set).sort((a, b) => a.localeCompare(b));
});

const availableScopes = computed(() => {
    const set = new Set();
    logs.value.forEach((l) => (l.scope || []).forEach((s) => set.add(s)));
    return Array.from(set).sort((a, b) => a.localeCompare(b));
});

const filtered = computed(() => {
    let list = [...logs.value];

    // order desc by date
    list.sort((a, b) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime());

    if (onlyImportant.value) {
        // simple: consider "warning" and anything with impact as important
        list = list.filter((l) => l.type === "warning" || !!l.impact);
    }

    if (type.value !== "all") list = list.filter((l) => l.type === type.value);
    if (scope.value !== "all") list = list.filter((l) => (l.scope || []).includes(scope.value));

    if (query.value.trim()) {
        const q = query.value.trim().toLowerCase();
        list = list.filter((l) => {
            const hay = `${l.title ?? ""} ${l.content ?? ""} ${l.impact ?? ""} ${(l.scope || []).join(" ")}`.toLowerCase();
            return hay.includes(q);
        });
    }

    return list;
});

const latestDateLabel = computed(() => {
    if (!logs.value.length) return "—";
    const newest = [...logs.value].sort((a, b) => new Date(b.created_at) - new Date(a.created_at))[0];
    return formatDate(newest.created_at);
});

function resetFilters() {
    query.value = "";
    type.value = "all";
    scope.value = "all";
    onlyImportant.value = false;
}

function formatDate(iso) {
    if (!iso) return "—";
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return "—";
    const dd = String(d.getDate()).padStart(2, "0");
    const mm = String(d.getMonth() + 1).padStart(2, "0");
    const yyyy = d.getFullYear();
    return `${dd}/${mm}/${yyyy}`;
}
</script>
