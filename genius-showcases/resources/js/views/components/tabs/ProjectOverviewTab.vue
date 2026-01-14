<template>
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        <!-- Overview -->
        <div class="lg:col-span-2 space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Resumen</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    {{ project.overview?.description }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="text-sm font-semibold text-slate-900">Objetivo</div>
                <p class="mt-1 text-sm leading-6 text-slate-600">
                    {{ project.overview?.goal }}
                </p>
            </div>
        </div>

        <!-- Milestones -->
        <div>
            <h3 class="text-sm font-semibold text-slate-900">Hitos</h3>
            <div class="mt-3 space-y-2">
                <div v-for="m in project.milestones" :key="m.title"
                    class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="text-base">{{ statusIcon(m.status) }}</span>
                        <span class="text-sm font-medium text-slate-800">{{ m.title }}</span>
                    </div>
                    <span class="text-xs font-semibold" :class="statusClass(m.status)">
                        {{ m.status }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    project: { type: Object, required: true },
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
