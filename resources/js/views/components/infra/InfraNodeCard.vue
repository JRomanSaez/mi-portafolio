<template>
    <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm min-w-[180px]">
        <div class="font-semibold text-slate-900">{{ data.label }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ data.subtitle }}</div>
        <div v-if="data.tag" class="mt-2 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[11px] text-slate-600">
            {{ data.tag }}
        </div>
    </div>
</template>

<script setup>
defineProps({ data: Object })
</script>
