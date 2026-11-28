<template>
    <div class="flex flex-wrap gap-2" role="tablist">
        <button v-for="t in tabs" :key="t.key" type="button" role="tab" class="gp-btn gp-btn--sm gp-btn-secondary"
            :aria-selected="modelValue === t.key" :aria-pressed="modelValue === t.key"
            @click="$emit('update:modelValue', t.key)">
            {{ t.label }}
        </button>
    </div>
</template>

<script setup>
/**
 * Barra de pestañas común (ficha pública y editor): botones secundarios del panel; el elegido, resaltado.
 */
defineProps({
    tabs: { type: Array, required: true },
    modelValue: { type: String, required: true },
});
defineEmits(["update:modelValue"]);
</script>
