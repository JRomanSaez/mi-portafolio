<template>
    <div v-if="modelValue" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40" @click="$emit('update:modelValue', false)"></div>

        <div class="gp-card relative w-full max-w-md p-5">
            <h3 class="text-base font-semibold text-slate-900">{{ title }}</h3>
            <p class="mt-2 text-sm text-slate-600">{{ description }}</p>

            <div class="mt-5 flex items-center justify-end gap-2">
                <button type="button"
                    class="gp-btn gp-btn-secondary"
                    @click="$emit('update:modelValue', false)">
                    Cancelar
                </button>

                <button type="button" class="gp-btn"
                    :class="danger ? 'gp-btn-danger-solid' : 'gp-btn-primary'"
                    @click="$emit('confirm')">
                    {{ confirmText }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: Boolean,
    title: String,
    description: String,
    confirmText: { type: String, default: "Confirmar" },
    danger: Boolean,
});
defineEmits(["update:modelValue", "confirm"]);
</script>
