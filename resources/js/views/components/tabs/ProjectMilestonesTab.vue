<template>
    <div>
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 class="text-lg font-bold text-ink-900">Hitos</h2>
                <p class="mt-1 text-sm text-ink-500">De dónde viene el proyecto y hacia dónde va.</p>
            </div>
            <span v-if="milestones.length" class="gp-pill gp-pill--done">{{ doneCount }} de {{ milestones.length }} completados</span>
        </div>

        <ol v-if="milestones.length" class="gp-timeline mt-6">
            <li v-for="m in milestones" :key="m.id ?? m.title" class="gp-timeline__item">
                <span class="gp-timeline__date">{{ formatDay(m.target_date) }}</span>
                <span class="gp-timeline__dot gp-status-dot" :data-status="m.status" aria-hidden="true"></span>
                <div class="min-w-0 pb-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-semibold text-ink-900 break-words">{{ m.title }}</h3>
                        <span v-if="m.status !== 'done'" class="gp-pill" :class="badgeOf(MILESTONE_STATUS, m.status)">
                            {{ labelOf(MILESTONE_STATUS, m.status) }}
                        </span>
                    </div>
                    <p v-if="m.description" class="mt-1 text-sm leading-6 text-ink-500">{{ m.description }}</p>
                </div>
            </li>
        </ol>
        <p v-else class="mt-4 text-ink-500">Este proyecto todavía no tiene hitos.</p>
    </div>
</template>

<script setup>
/**
 * Pestaña «Hitos» de la ficha: línea de tiempo con la fecha a la izquierda y un punto por hito
 * (lleno si está completado, a medias si está en curso, hueco si está planificado).
 */
import { computed } from "vue";
import { MILESTONE_STATUS, labelOf, badgeOf, formatDay } from "@/utils/mapper";

const props = defineProps({
    milestones: { type: Array, required: true },
});

const doneCount = computed(() => props.milestones.filter((m) => m.status === "done").length);
</script>
