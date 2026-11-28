<template>
    <div class="space-y-5">
        <div>
            <h2 class="text-lg font-bold text-ink-900">Demos</h2>
            <p class="mt-1 text-sm text-ink-500">Capturas, vídeos y enlaces del proyecto en marcha.</p>
        </div>

        <div v-if="demos.length" class="flex flex-wrap gap-2" role="group" aria-label="Filtrar por tipo">
            <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary" :aria-pressed="type === 'all'" @click="type = 'all'">
                Todas <span class="text-ink-500">{{ demos.length }}</span>
            </button>
            <button v-for="(n, key) in countByType" :key="key" type="button" class="gp-btn gp-btn--sm gp-btn-secondary"
                :aria-pressed="type === key" @click="type = type === key ? 'all' : key">
                {{ labelOf(DEMO_TYPE, key) }} <span class="text-ink-500">{{ n }}</span>
            </button>
        </div>

        <div v-if="filtered.length" class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
            <DemoCard v-for="d in filtered" :key="d.id" :demo="d" :feature-title="featureTitles[d.feature_id] ?? ''" @open="activeDemo = $event" />
        </div>
        <p v-else class="text-ink-500">Este proyecto todavía no tiene demos publicadas.</p>

        <DemoModal :open="!!activeDemo" :demo="activeDemo" @close="activeDemo = null" />
    </div>
</template>

<script setup>
/**
 * Pestaña «Demos» de la ficha: todas las demos, filtrables por tipo, con la funcionalidad que ilustra cada una.
 * Los borradores solo llegan si quien mira es el dueño.
 */
import { computed, ref } from "vue";
import { DEMO_TYPE, labelOf } from "@/utils/mapper";
import DemoCard from "../demos/DemoCard.vue";
import DemoModal from "../demos/DemoModal.vue";

const props = defineProps({
    project: { type: Object, required: true },
});

const type = ref("all");
const activeDemo = ref(null);

const demos = computed(() => props.project?.demos ?? []);
const filtered = computed(() => demos.value.filter((d) => type.value === "all" || d.type === type.value));

const countByType = computed(() => {
    const counts = {};
    for (const d of demos.value) counts[d.type] = (counts[d.type] ?? 0) + 1;
    return counts;
});

const featureTitles = computed(() => Object.fromEntries((props.project?.features ?? []).map((f) => [f.id, f.title])));
</script>
