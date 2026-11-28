<template>
    <div>
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-ink-900">Funcionalidades</h2>
                <p class="mt-1 text-sm text-ink-500">Qué hace el proyecto. Elige una para ver su detalle.</p>
            </div>
            <label class="relative w-full sm:w-72">
                <span class="sr-only">Buscar funcionalidades</span>
                <UiIcon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-500" />
                <input v-model="query" type="search" class="gp-input pl-9" placeholder="Buscar…" />
            </label>
        </div>

        <!-- Filtros en pastillas -->
        <div class="mt-4 flex flex-wrap items-center gap-2" role="group" aria-label="Filtrar por tipo">
            <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary" :aria-pressed="type === 'all'" @click="type = 'all'">
                Todas <span class="text-ink-500">{{ allFeatures.length }}</span>
            </button>
            <button v-for="(n, key) in countByType" :key="key" type="button" class="gp-btn gp-btn--sm gp-btn-secondary"
                :aria-pressed="type === key" @click="type = type === key ? 'all' : key">
                {{ labelOf(FEATURE_STATUS, key) }} <span class="text-ink-500">{{ n }}</span>
            </button>
        </div>
        <div v-if="modules.length" class="mt-2 flex flex-wrap items-center gap-2" role="group" aria-label="Filtrar por módulo">
            <span class="text-sm text-ink-500">Módulo:</span>
            <button v-for="m in modules" :key="m" type="button" class="gp-pill gp-chip" :aria-pressed="module === m"
                @click="module = module === m ? 'all' : m">{{ m }}</button>
        </div>

        <div v-if="filtered.length" class="mt-5 grid gap-4 lg:grid-cols-5">
            <!-- Lista -->
            <div class="lg:col-span-2">
            <ul class="gp-card gp-feature-list" role="listbox" aria-label="Funcionalidades"
                tabindex="0" :aria-activedescendant="selected ? `feature-${selected.id}` : undefined" @keydown="onKey">
                <li v-for="f in filtered" :id="`feature-${f.id}`" :key="f.id" role="option" :aria-selected="selected?.id === f.id"
                    class="gp-feature-item" @click="select(f)">
                    <span class="min-w-0">
                        <span class="flex items-center gap-1.5 font-semibold text-ink-900">
                            <span v-if="f.is_featured" class="text-brand-600" aria-label="Destacada">★</span>
                            <span class="truncate">{{ f.title }}</span>
                            <span v-if="demoCount[f.id]" class="gp-pill shrink-0" :title="`${demoCount[f.id]} demo(s)`">▶ {{ demoCount[f.id] }}</span>
                        </span>
                        <span class="mt-0.5 block truncate text-xs text-ink-500">{{ (f.modules || []).join(' · ') || labelOf(FEATURE_STATUS, f.status) }}</span>
                    </span>
                    <span class="gp-impact" :data-impact="f.impact" :title="labelOf(IMPACT, f.impact)"></span>
                </li>
            </ul>
            <p class="mt-2 flex flex-wrap items-center gap-3 px-1 text-xs text-ink-500" aria-hidden="true">
                Impacto:
                <span class="inline-flex items-center gap-1"><span class="gp-impact" data-impact="high"></span> alto</span>
                <span class="inline-flex items-center gap-1"><span class="gp-impact" data-impact="medium"></span> medio</span>
                <span class="inline-flex items-center gap-1"><span class="gp-impact" data-impact="low"></span> bajo</span>
            </p>
            </div>

            <!-- Detalle (en móvil se abre encima) -->
            <article v-if="selected" class="lg:col-span-3" :class="sheetOpen ? 'gp-sheet' : 'hidden lg:block'">
                <div class="gp-card p-6 lg:sticky lg:top-36">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-2xl font-extrabold tracking-tight text-ink-900 break-words">{{ selected.title }}</h3>
                        <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary lg:hidden" aria-label="Cerrar" @click="sheetOpen = false">
                            <UiIcon name="x" />
                        </button>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span v-if="selected.is_featured" class="gp-pill gp-pill--done">★ Destacada</span>
                        <span v-if="selected.status" class="gp-pill" :class="badgeOf(FEATURE_STATUS, selected.status)">{{ labelOf(FEATURE_STATUS, selected.status) }}</span>
                        <span v-if="selected.impact" class="gp-pill" :class="badgeOf(IMPACT, selected.impact)">{{ labelOf(IMPACT, selected.impact) }}</span>
                    </div>

                    <p v-if="selected.description" class="mt-5 whitespace-pre-line leading-7 text-ink-700">{{ selected.description }}</p>
                    <p v-else class="mt-5 text-ink-500">Sin descripción.</p>

                    <div v-if="selectedDemos.length" class="mt-6">
                        <p class="text-sm font-semibold text-ink-500">Míralo en acción</p>
                        <div class="mt-2 grid gap-3 sm:grid-cols-2">
                            <DemoCard v-for="d in selectedDemos" :key="d.id" :demo="d" @open="activeDemo = $event" />
                        </div>
                    </div>

                    <div v-if="selected.modules?.length" class="mt-5">
                        <p class="text-sm font-semibold text-ink-500">Módulos</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <button v-for="m in selected.modules" :key="m" type="button" class="gp-pill gp-chip"
                                :title="`Ver solo «${m}»`" @click="filterByModule(m)">{{ m }}</button>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-ink-100 pt-4">
                        <div class="flex flex-wrap gap-2">
                            <a v-if="selected.example_url" :href="selected.example_url" target="_blank" rel="noopener" class="gp-btn gp-btn--sm gp-btn-primary">
                                <UiIcon name="link" /> Ver ejemplo
                            </a>
                            <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary" @click="copyLink">
                                <UiIcon name="link" /> Copiar enlace
                            </button>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-ink-500">{{ position + 1 }} de {{ filtered.length }}</span>
                            <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary" :disabled="position <= 0" aria-label="Anterior" @click="move(-1)">
                                <UiIcon name="back" />
                            </button>
                            <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary" :disabled="position >= filtered.length - 1" aria-label="Siguiente" @click="move(1)">
                                <UiIcon name="back" class="rotate-180" />
                            </button>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <div v-else class="gp-card mt-5 p-6 text-center">
            <p class="font-semibold text-ink-900">{{ allFeatures.length ? 'No hay resultados' : 'Este proyecto todavía no tiene funcionalidades' }}</p>
            <button v-if="allFeatures.length" type="button" class="gp-btn gp-btn--sm gp-btn-secondary mt-3" @click="resetFilters">Quitar filtros</button>
        </div>

        <DemoModal :open="!!activeDemo" :demo="activeDemo" @close="activeDemo = null" />
    </div>
</template>

<script setup>
/**
 * Pestaña «Funcionalidades» de la ficha: lista compacta (destacadas primero) con filtros en pastillas y el detalle
 * de la elegida al lado; en móvil el detalle se abre encima. ?f=<id> abre una concreta (enlace para compartir).
 */
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useNotifyStore } from "@/stores/notify";
import { FEATURE_STATUS, IMPACT, labelOf, badgeOf } from "@/utils/mapper";
import UiIcon from "@/views/components/icons/UiIcon.vue";
import DemoCard from "@/views/components/demos/DemoCard.vue";
import DemoModal from "@/views/components/demos/DemoModal.vue";

const props = defineProps({
    project: { type: Object, required: true },
});

const route = useRoute();
const router = useRouter();
const notify = useNotifyStore();

const query = ref("");
const type = ref("all");
const module = ref("all");
const selectedId = ref(Number(route.query.f) || null);
const sheetOpen = ref(false);
const activeDemo = ref(null);

const IMPACT_ORDER = { high: 0, medium: 1, low: 2 };

const allFeatures = computed(() =>
    [...(props.project.features || [])].sort((a, b) =>
        Number(b.is_featured) - Number(a.is_featured) || (IMPACT_ORDER[a.impact] ?? 3) - (IMPACT_ORDER[b.impact] ?? 3)
    )
);

const countByType = computed(() => {
    const counts = {};
    for (const f of allFeatures.value) if (f.status) counts[f.status] = (counts[f.status] ?? 0) + 1;
    return counts;
});

const modules = computed(() => [...new Set(allFeatures.value.flatMap((f) => f.modules || []))].sort((a, b) => a.localeCompare(b)));

const filtered = computed(() => {
    const q = query.value.trim().toLowerCase();
    return allFeatures.value.filter((f) =>
        (type.value === "all" || f.status === type.value)
        && (module.value === "all" || (f.modules || []).includes(module.value))
        && (!q || `${f.title ?? ""} ${f.description ?? ""} ${(f.modules || []).join(" ")}`.toLowerCase().includes(q))
    );
});

const demoCount = computed(() => {
    const counts = {};
    for (const d of props.project.demos || []) if (d.feature_id) counts[d.feature_id] = (counts[d.feature_id] ?? 0) + 1;
    return counts;
});

// Si la elegida deja de verse por un filtro, se elige la primera que quede.
const selected = computed(() => filtered.value.find((f) => f.id === selectedId.value) ?? filtered.value[0] ?? null);
const selectedDemos = computed(() => (props.project.demos || []).filter((d) => d.feature_id === selected.value?.id));
const position = computed(() => filtered.value.findIndex((f) => f.id === selected.value?.id));

watch(selected, (f) => {
    if (f && String(route.query.f) !== String(f.id)) {
        router.replace({ query: { ...route.query, tab: "features", f: f.id } });
    }
});

function select(f) {
    selectedId.value = f.id;
    sheetOpen.value = true;
}

function move(step) {
    const next = filtered.value[position.value + step];
    if (next) selectedId.value = next.id;
}

function onKey(e) {
    if (e.key === "ArrowDown" || e.key === "ArrowUp") {
        e.preventDefault();
        move(e.key === "ArrowDown" ? 1 : -1);
    }
}

function filterByModule(m) {
    module.value = m;
    sheetOpen.value = false;
}

function resetFilters() {
    query.value = "";
    type.value = "all";
    module.value = "all";
}

async function copyLink() {
    try {
        await navigator.clipboard.writeText(window.location.href);
        notify.success("Enlace copiado.");
    } catch {
        notify.failed("No se pudo copiar el enlace.");
    }
}
</script>
