<template>
    <div class="flex items-center gap-2">
        <span class="rounded-full px-2.5 py-1 text-xs font-semibold ring-1" :class="statusClass">
            {{ status }}
        </span>
        <span class="rounded-full px-2.5 py-1 text-xs font-semibold ring-1" :class="visibilityClass">
            {{ visibility }}
        </span>
    </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    status: { type: String, required: true },
    visibility: { type: String, required: true },
});

const statusClass = computed(() => {
    if (props.status === "done") return "bg-emerald-50 text-emerald-700 ring-emerald-200";
    if (props.status === "planned") return "bg-slate-100 text-slate-700 ring-slate-200";
    return "bg-amber-50 text-amber-700 ring-amber-200";
});

const visibilityClass = computed(() => {
    if (props.visibility === "public") return "bg-sky-50 text-sky-700 ring-sky-200";
    return "bg-violet-50 text-violet-700 ring-violet-200";
});
</script>
