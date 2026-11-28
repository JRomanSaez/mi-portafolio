<template>
    <div class="flex flex-wrap items-center gap-2">
        <span class="gp-pill" :class="badgeOf(PROJECT_STATUS, status)">{{ labelOf(PROJECT_STATUS, status) }}</span>
        <span class="gp-pill" :class="badgeOf(VISIBILITY, visibility)">{{ labelOf(VISIBILITY, visibility) }}</span>
    </div>
</template>

<script setup>
/**
 * Pastillas de estado y visibilidad de un proyecto, con los textos y colores comunes (utils/mapper).
 */
import { PROJECT_STATUS, VISIBILITY, labelOf, badgeOf } from "@/utils/mapper";

defineProps({
    status: { type: String, required: true },
    visibility: { type: String, required: true },
});
</script>
