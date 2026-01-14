<template>
    <div v-if="open" class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-black/40" @click="$emit('close')"></div>

        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="w-full max-w-4xl overflow-hidden rounded-2xl bg-white shadow-xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-200 p-4">
                    <div>
                        <div class="text-lg font-semibold text-slate-900">{{ demo?.title }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ demo?.description }}</div>
                    </div>
                    <button
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                        @click="$emit('close')" type="button">
                        Cerrar
                    </button>
                </div>

                <div class="p-4">
                    <DemoPlayer v-if="demo?.type === 'video'" :demo="demo" />
                    <DemoGallery v-else-if="demo?.type === 'image'" :demo="demo" />
                    <div v-else class="text-sm text-slate-600">Tipo de demo no soportado.</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import DemoPlayer from "./DemoPlayer.vue";
import DemoGallery from "./DemoGallery.vue";

defineProps({
    open: { type: Boolean, default: false },
    demo: { type: Object, default: null },
});

defineEmits(["close"]);
</script>
