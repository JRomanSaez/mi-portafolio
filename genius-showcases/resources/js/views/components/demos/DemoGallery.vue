<template>
    <div class="space-y-3">
        <div v-if="images.length" class="grid grid-cols-2 gap-3 md:grid-cols-3">
            <button v-for="img in images" :key="img.src"
                class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50" type="button"
                @click="active = img">
                <img :src="img.src" :alt="img.alt || 'screenshot'" class="h-40 w-full object-cover" loading="lazy" />
            </button>
        </div>

        <div v-else class="text-sm text-slate-600">No hay imágenes.</div>

        <div v-if="active" class="overflow-hidden rounded-2xl border border-slate-200">
            <img :src="active.src" :alt="active.alt || 'preview'" class="w-full object-contain bg-white" />
            <div class="border-t border-slate-200 p-3 text-sm text-slate-700">
                {{ active.alt || "Vista previa" }}
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";

const props = defineProps({
    demo: { type: Object, required: true },
});

const images = computed(() => (props.demo.assets || []).filter((a) => a.type === "image"));
const active = ref(null);

watch(
    () => props.demo,
    () => {
        active.value = images.value[0] ?? null;
    },
    { immediate: true }
);
</script>
