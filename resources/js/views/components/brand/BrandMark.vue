<!--
  Símbolo «G» común a todas las líneas Genius (genius-order/docs/BRAND.md §2): no se cambia la forma,
  solo los colores, que salen de la escala brand-* de esta línea.
-->
<template>
    <svg viewBox="0 0 40 40" :width="size" :height="size" role="img" :aria-label="APP_NAME">
        <defs>
            <linearGradient :id="gradientId" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="var(--color-brand-500)" />
                <stop offset="1" stop-color="var(--color-brand-800)" />
            </linearGradient>
        </defs>
        <rect width="40" height="40" rx="11" :fill="`url(#${gradientId})`" />
        <path d="M27.5 14.2A9 9 0 1 0 29 22h-8.2" fill="none" stroke="#fff" stroke-width="3.6"
            stroke-linecap="round" stroke-linejoin="round" />
        <circle cx="28.6" cy="11.4" r="2.6" fill="var(--color-brand-300)" />
    </svg>
</template>

<script setup>
import { useId } from "vue";
import { APP_NAME } from "@/config/brand";

defineProps({
    size: { type: Number, default: 32 },
});

// Id único: con varios símbolos en la página, un id fijo haría que todos usaran el primer degradado.
const gradientId = `gp-mark-${useId()}`;
</script>
