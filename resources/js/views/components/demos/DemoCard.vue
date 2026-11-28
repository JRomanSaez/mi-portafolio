<template>
    <button type="button" class="gp-card gp-demo-card group w-full overflow-hidden text-left" @click="emit('open', demo)">
        <div class="relative">
            <img v-if="cover" :src="cover" :alt="demo.title || 'Demo'" class="h-40 w-full object-cover" loading="lazy" />
            <div v-else class="grid h-40 w-full place-items-center bg-brand-50 text-brand-700">
                <span class="flex items-center gap-2 text-sm font-semibold"><UiIcon name="link" class="h-5 w-5" /> {{ host }}</span>
            </div>
            <span class="gp-pill absolute left-3 top-3 bg-white">{{ labelOf(DEMO_TYPE, demo.type) }}</span>
            <span v-if="demo.status !== 'published'" class="gp-pill gp-pill--action absolute right-3 top-3">Borrador</span>
            <span v-if="demo.type === 'video'" class="absolute inset-0 grid place-items-center" aria-hidden="true">
                <span class="grid h-12 w-12 place-items-center rounded-full bg-white/90 text-brand-700 shadow">▶</span>
            </span>
        </div>
        <div class="p-4">
            <p class="font-semibold text-ink-900 line-clamp-1">{{ demo.title || 'Sin título' }}</p>
            <p v-if="demo.description" class="mt-1 text-sm text-ink-500 line-clamp-2">{{ demo.description }}</p>
            <p v-if="featureTitle" class="mt-2 text-xs font-medium text-brand-700">De: {{ featureTitle }}</p>
        </div>
    </button>
</template>

<script setup>
/**
 * Tarjeta de una demo (imagen, vídeo o enlace) con su portada; al pulsarla se abre en el reproductor.
 */
import { computed } from "vue";
import { DEMO_TYPE, labelOf } from "@/utils/mapper";
import UiIcon from "@/views/components/icons/UiIcon.vue";

const props = defineProps({
    demo: { type: Object, required: true },
    featureTitle: { type: String, default: "" },
});
const emit = defineEmits(["open"]);

const cover = computed(() => {
    if (props.demo.file_url && ["image", "video"].includes(props.demo.type)) return props.demo.file_url;
    const id = youTubeId(props.demo.url);
    return id ? `https://img.youtube.com/vi/${id}/hqdefault.jpg` : null;
});

const host = computed(() => {
    try {
        return new URL(props.demo.url).host;
    } catch {
        return "Enlace";
    }
});

function youTubeId(url = "") {
    const m = String(url || "").match(/(?:[?&]v=|youtu\.be\/|youtube\.com\/embed\/)([^?&/]+)/);
    return m?.[1] ?? "";
}
</script>
