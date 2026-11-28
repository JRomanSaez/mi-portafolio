<template>
    <div class="gp-card p-4">
        <div class="flex flex-wrap items-center gap-2">
            <h4 class="font-semibold text-ink-900 break-words">{{ feature.title }}</h4>
            <span v-if="feature.is_featured" class="gp-pill gp-pill--done">Destacada</span>
        </div>
        <p v-if="feature.description" class="mt-2 text-sm leading-6 text-ink-700">{{ feature.description }}</p>

        <div class="mt-3 flex flex-wrap gap-2">
            <span v-if="feature.status" class="gp-pill" :class="badgeOf(FEATURE_STATUS, feature.status)">{{ labelOf(FEATURE_STATUS, feature.status) }}</span>
            <span v-if="feature.impact" class="gp-pill" :class="badgeOf(IMPACT, feature.impact)">{{ labelOf(IMPACT, feature.impact) }}</span>
        </div>

        <!-- Modules -->
        <div v-if="feature.modules?.length" class="mt-3 flex flex-wrap gap-2">
            <span v-for="m in feature.modules" :key="m"
                class="gp-pill">
                {{ m }}
            </span>
        </div>

        <div v-if="feature.example_url" class="mt-4 flex justify-end">
            <a v-if="feature.example_url" :href="feature.example_url" target="_blank" rel="noopener"
                class="gp-btn gp-btn--sm gp-btn-secondary">
                <UiIcon name="link" /> Ver ejemplo
            </a>
        </div>
    </div>
</template>

<script setup>
/**
 * Tarjeta de una funcionalidad en la ficha pública: título, descripción, tipo, impacto y módulos.
 */
import { FEATURE_STATUS, IMPACT, labelOf, badgeOf } from "@/utils/mapper";
import UiIcon from "@/views/components/icons/UiIcon.vue";

defineProps({
    feature: { type: Object, required: true },
});
</script>
