<template>
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        <!-- Overview -->
        <div class="lg:col-span-2 space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Resumen</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    {{ project?.description }}
                </p>
            </div>
            <div>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Medio subidos: {{ demos.length }}
                </p>
            </div>
        </div>

        <!-- Milestones -->
        <div>
            <h3 class="text-sm font-semibold text-slate-900">Hitos</h3>
            <div class="mt-3 space-y-2">
                <div v-for="m in milestones" :key="m.title"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2">
                    <!-- Fila superior -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-base">{{ statusIcon(m.status) }}</span>
                            <span class="text-sm font-medium text-slate-800">
                                {{ m.title }}
                            </span>
                        </div>

                        <span class="text-xs font-semibold" :class="statusClass(m.status)">
                            {{ labelOf(PROJECT_STATUS, m.status) }}
                        </span>
                    </div>

                    <!-- Descripción debajo -->
                    <p class="mt-1 text-xs text-slate-500 leading-snug line-clamp-2">
                        {{ m.description }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</template>

<script setup>
import { labelOf, PROJECT_STATUS, VISIBILITY } from "../../../utils/mapper"
defineProps({
    project: { type: Object, required: true },
    milestones: { type: Array, required: true },
    demos: { type: Array, required: true },
});

function statusIcon(status) {
    if (status === "done") return "✅";
    if (status === "in_progress") return "⏳";
    return "🗓️";
}

function statusClass(status) {
    if (status === "done") return "text-emerald-700";
    if (status === "in_progress") return "text-amber-700";
    return "text-slate-500";
}
</script>
