<template>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="lg:col-span-2">
            <h2 class="text-lg font-bold text-ink-900">Resumen</h2>
            <p v-if="project?.description" class="mt-2 whitespace-pre-line leading-7 text-ink-700">{{ project.description }}</p>
            <p v-else class="mt-2 text-ink-500">Este proyecto todavía no tiene descripción.</p>
        </section>

        <aside class="space-y-4">
            <div v-if="nextMilestone" class="gp-card p-4">
                <p class="text-sm font-semibold text-ink-500">Siguiente hito</p>
                <p class="mt-1 font-bold text-ink-900 break-words">{{ nextMilestone.title }}</p>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <span class="gp-pill" :class="badgeOf(MILESTONE_STATUS, nextMilestone.status)">{{ labelOf(MILESTONE_STATUS, nextMilestone.status) }}</span>
                    <span v-if="nextMilestone.target_date" class="text-sm text-ink-500">{{ formatDay(nextMilestone.target_date) }}</span>
                </div>
                <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary mt-3" @click="$emit('go', 'milestones')">Ver todos los hitos</button>
            </div>

            <div v-if="openCount" class="gp-card p-4">
                <p class="text-sm font-semibold text-ink-500">Debate</p>
                <p class="mt-1 font-bold text-ink-900">
                    {{ openCount }} {{ openCount === 1 ? 'pregunta abierta' : 'preguntas abiertas' }}
                </p>
                <p class="mt-1 text-sm text-ink-500 break-words">{{ firstOpen.question }}</p>
                <button type="button" class="gp-btn gp-btn--sm gp-btn-secondary mt-3" @click="$emit('go', 'debate')">Ir al debate</button>
            </div>
        </aside>
    </div>
</template>

<script setup>
/**
 * Pestaña «Resumen» de la ficha: la descripción y, al lado, el siguiente hito y el estado del debate,
 * con acceso a sus pestañas.
 */
import { computed } from "vue";
import { MILESTONE_STATUS, labelOf, badgeOf, formatDay } from "@/utils/mapper";

const props = defineProps({
    project: { type: Object, required: true },
    milestones: { type: Array, required: true },
    questions: { type: Array, default: () => [] },
});
defineEmits(["go"]);

const nextMilestone = computed(() =>
    props.milestones.find((m) => m.status === "in_progress") ?? props.milestones.find((m) => m.status !== "done") ?? null
);
const openQuestions = computed(() => props.questions.filter((q) => q.status !== "closed"));
const openCount = computed(() => openQuestions.value.length);
const firstOpen = computed(() => openQuestions.value[0] ?? null);
</script>
