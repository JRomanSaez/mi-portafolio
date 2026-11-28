<template>
    <section class="gp-card p-5">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-bold text-ink-900">Preguntas abiertas</h2>
            <span class="gp-pill gp-pill--action">{{ questions.length }}</span>
        </div>
        <ul class="mt-4 space-y-3">
            <li v-for="q in questions" :key="q.id ?? q.question" class="border-l-2 border-brand-200 pl-3">
                <p class="font-semibold text-ink-900 break-words">{{ q.question }}</p>
                <p v-if="q.context" class="mt-1 whitespace-pre-line text-sm text-ink-500">{{ q.context }}</p>
            </li>
        </ul>
    </section>
</template>

<script setup>
/**
 * Preguntas abiertas del proyecto (lo que aún está por decidir), en la pestaña «Resumen» de la ficha.
 */
defineProps({ questions: { type: Array, required: true } });
</script>
