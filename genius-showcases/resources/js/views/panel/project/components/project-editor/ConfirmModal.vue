<template>
    <div v-if="modelValue" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40" @click="$emit('update:modelValue', false)"></div>

        <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl">
            <h3 class="text-base font-semibold text-slate-900">{{ title }}</h3>
            <p class="mt-2 text-sm text-slate-600">{{ description }}</p>

            <div class="mt-5 flex items-center justify-end gap-2">
                <button type="button"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    @click="$emit('update:modelValue', false)">
                    Cancelar
                </button>

                <button type="button" class="rounded-xl px-4 py-2 text-sm font-medium text-white"
                    :class="danger ? 'bg-rose-600 hover:bg-rose-700' : 'bg-slate-900 hover:bg-slate-800'"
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
