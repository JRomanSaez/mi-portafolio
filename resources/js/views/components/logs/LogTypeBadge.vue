<template>
    <span class="rounded-full px-2 py-0.5 text-xs font-semibold ring-1" :class="badgeClass">
        {{ typeLabel }}
    </span>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    type: { type: String, default: "change" },
});

const badgeClass = computed(() => {
    const t = props.type;
    if (t === "decision") return "bg-indigo-50 text-indigo-700 ring-indigo-200";
    if (t === "progress") return "bg-emerald-50 text-emerald-700 ring-emerald-200";
    if (t === "change") return "bg-sky-50 text-sky-700 ring-sky-200";
    if (t === "fix") return "bg-amber-50 text-amber-700 ring-amber-200";
    if (t === "warning") return "bg-rose-50 text-rose-700 ring-rose-200";
    return "bg-slate-100 text-slate-700 ring-slate-200";
});

const typeLabel = computed(() => {
    const t = props.type;
    if (t === "decision") return "decision";
    if (t === "progress") return "progress";
    if (t === "change") return "change";
    if (t === "fix") return "fix";
    if (t === "warning") return "warning";
    return t || "log";
});
</script>
