<template>
    <div class="relative pl-10">
        <!-- dot -->
        <div class="absolute left-[7px] top-4 h-4 w-4 rounded-full border-2 border-white shadow-sm" :class="dotClass">
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-2 md:flex-row md:items-start md:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-semibold text-slate-900 truncate">
                            {{ log.title }}
                        </h3>
                        <LogTypeBadge :type="log.type" />
                    </div>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        {{ log.content }}
                    </p>

                    <div v-if="log.impact"
                        class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700">
                        <span class="font-semibold">Impacto:</span> {{ log.impact }}
                    </div>

                    <div v-if="(log.scope || []).length" class="mt-3 flex flex-wrap gap-2">
                        <span v-for="s in log.scope" :key="s"
                            class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                            {{ s }}
                        </span>
                    </div>
                </div>

                <div class="shrink-0 text-xs font-semibold text-slate-500 md:text-right">
                    {{ formatDate(log.created_at) }}
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from "vue";
import LogTypeBadge from "./LogTypeBadge.vue";

const props = defineProps({
    log: { type: Object, required: true },
});

const dotClass = computed(() => {
    const t = props.log?.type;
    if (t === "decision") return "bg-indigo-500";
    if (t === "progress") return "bg-emerald-500";
    if (t === "change") return "bg-sky-500";
    if (t === "fix") return "bg-amber-500";
    if (t === "warning") return "bg-rose-500";
    return "bg-slate-400";
});

function formatDate(iso) {
    if (!iso) return "—";
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return "—";
    const dd = String(d.getDate()).padStart(2, "0");
    const mm = String(d.getMonth() + 1).padStart(2, "0");
    const yyyy = d.getFullYear();
    return `${dd}/${mm}/${yyyy}`;
}
</script>
