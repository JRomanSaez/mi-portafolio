<template>
    <div class="mt-8 flex flex-wrap gap-2">
        <button v-for="t in tabs" :key="t.key" type="button" @click="$emit('update:modelValue', t.key)"
            class="rounded-xl px-3 py-2 text-sm font-medium cursor-pointer" :class="modelValue === t.key
                ? 'bg-brand-800 text-white'
                : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">
            {{ t.label }}
        </button>
    </div>
</template>

<script setup>
defineProps({ modelValue: String });
defineEmits(["update:modelValue"]);

const tabs = [
    { key: "overview", label: "Overview" },
    { key: "features", label: "Features" },
    { key: "milestones", label: "Hitos" },
    { key: "infra", label: "Infra" },
    { key: "demos", label: "Demos" },
];
</script>
