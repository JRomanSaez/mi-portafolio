<template>
    <span class="gp-pill" :class="badgeOf(LOG_TYPE, type)">{{ labelOf(LOG_TYPE, type) || "Registro" }}</span>
</template>

<script setup>
/**
 * Pastilla del tipo de entrada del registro (decisión, avance, cambio, arreglo, aviso).
 */
import { LOG_TYPE, labelOf, badgeOf } from "@/utils/mapper";

defineProps({
    type: { type: String, default: "change" },
});
</script>
