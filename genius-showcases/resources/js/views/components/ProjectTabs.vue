<template>
    <div class="flex flex-wrap gap-2">
        <button v-for="t in tabs" :key="t.key" class="rounded-xl px-3 py-2 text-sm font-semibold ring-1 transition"
            :class="modelValue === t.key
                ? 'bg-slate-900 text-white ring-slate-900'
                : 'bg-white text-slate-700 ring-slate-200 hover:bg-slate-50'" @click="$emit('update:modelValue', t.key)">
            {{ t.label }}
        </button>
    </div>
</template>

<script setup>
defineProps({
    tabs: { type: Array, required: true },
    modelValue: { type: String, required: true },
});
defineEmits(["update:modelValue"]);
</script>
