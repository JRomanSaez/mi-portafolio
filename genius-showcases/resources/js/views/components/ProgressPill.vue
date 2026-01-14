<template>
    <span class="inline-flex items-center rounded-full bg-slate-900 px-2.5 py-1 text-xs font-semibold text-white">
        {{ value }}%
    </span>
</template>

<script setup>
defineProps({
    value: { type: Number, required: true },
});
</script>
