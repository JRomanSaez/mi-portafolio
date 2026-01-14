<template>
    <div
        class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md">
        <!-- accent bar -->
        <div class="absolute inset-x-0 top-0 h-1" :class="accentClass"></div>

        <!-- Header -->
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h4 class="text-sm font-semibold text-slate-900">
                        {{ feature.title }}
                    </h4>
                    <span class="rounded-full px-2 py-0.5 text-xs font-semibold ring-1" :class="statusBadgeClass">
                        {{ feature.status }}
                    </span>
                </div>

                <p class="mt-2 text-sm leading-6 text-slate-600">
                    {{ feature.description }}
                </p>
            </div>
        </div>

        <!-- Impact -->
        <div v-if="feature.impact"
            class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700">
            <span class="font-semibold">Impacto:</span>
            {{ feature.impact }}
        </div>

        <!-- Modules -->
        <div v-if="feature.modules?.length" class="mt-3 flex flex-wrap gap-2">
            <span v-for="m in feature.modules" :key="m"
                class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                {{ m }}
            </span>
        </div>

        <!-- Footer -->
        <div class="mt-4 flex items-center justify-between">
            <div class="text-xs text-slate-500">
                #{{ feature.order ?? "—" }}
            </div>

            <a v-if="feature.example_url" :href="feature.example_url" target="_blank"
                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 hover:bg-slate-50">
                Ver ejemplo →
            </a>
        </div>
    </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    feature: {
        type: Object,
        required: true,
    },
});

const statusBadgeClass = computed(() => {
    if (props.feature.status === "done") {
        return "bg-emerald-50 text-emerald-700 ring-emerald-200";
    }
    if (props.feature.status === "building") {
        return "bg-amber-50 text-amber-700 ring-amber-200";
    }
    return "bg-slate-100 text-slate-700 ring-slate-200";
});

const accentClass = computed(() => {
    if (props.feature.status === "done") return "bg-emerald-500";
    if (props.feature.status === "building") return "bg-amber-500";
    return "bg-slate-400";
});
</script>
