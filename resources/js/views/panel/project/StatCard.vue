<template>
    <div class="gp-card p-5">
        <span v-if="pill" class="gp-pill" :class="pill">{{ title }}</span>
        <p v-else class="text-sm font-semibold text-ink-500">{{ title }}</p>
        <p class="mt-3 text-3xl font-extrabold tracking-tight text-ink-900">{{ value }}</p>
    </div>
</template>

<script setup>
/**
 * Indicador del panel: un número con su título; si es un estado, el título va en su pastilla de color.
 */
defineProps({
    title: { type: String, required: true },
    value: { type: [String, Number], required: true },
    pill: { type: String, default: "" },
});
</script>
