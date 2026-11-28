<template>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section>
                <h2 class="text-lg font-bold text-ink-900">Resumen</h2>
                <p v-if="project?.description" class="mt-2 whitespace-pre-line leading-7 text-ink-700">{{ project.description }}</p>
                <p v-else class="mt-2 text-ink-500">Este proyecto todavía no tiene descripción.</p>
            </section>
            <OpenQuestionsPanel v-if="questions.length" :questions="questions" />
        </div>

        <section>
            <h2 class="text-lg font-bold text-ink-900">Hitos</h2>
            <ol v-if="milestones.length" class="mt-3 space-y-2">
                <li v-for="m in milestones" :key="m.id ?? m.title" class="gp-card px-4 py-3">
                    <div class="flex items-start justify-between gap-2">
                        <span class="font-semibold text-ink-900 break-words">{{ m.title }}</span>
                        <span class="gp-pill shrink-0" :class="badgeOf(MILESTONE_STATUS, m.status)">{{ labelOf(MILESTONE_STATUS, m.status) }}</span>
                    </div>
                    <p v-if="m.description" class="mt-1 text-sm leading-snug text-ink-500">{{ m.description }}</p>
                    <p v-if="m.target_date" class="mt-1 text-xs font-medium text-ink-500">{{ formatDate(m.target_date) }}</p>
                </li>
            </ol>
            <p v-else class="mt-2 text-ink-500">Sin hitos todavía.</p>
        </section>
    </div>
</template>

<script setup>
/**
 * Pestaña «Resumen» de la ficha: descripción, preguntas abiertas e hitos con su estado y fecha.
 */
import { MILESTONE_STATUS, labelOf, badgeOf } from "@/utils/mapper";
import OpenQuestionsPanel from "@/views/components/OpenQuestionsPanel.vue";

defineProps({
    project: { type: Object, required: true },
    milestones: { type: Array, required: true },
    questions: { type: Array, default: () => [] },
});

const dateFormat = new Intl.DateTimeFormat("es-ES", { day: "numeric", month: "short", year: "numeric" });

/** «2026-10-16» o «2026-10-16T00:00:00Z» → «16 oct 2026». Se lee como fecha local: en UTC saldría el día anterior. */
function formatDate(value) {
    const m = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(value ?? ""));
    return m ? dateFormat.format(new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3]))) : "";
}
</script>
