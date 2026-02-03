<template>
    <button type="button" class="group w-full overflow-hidden rounded-2xl border border-slate-200 bg-white text-left
         shadow-sm transition-all duration-300 ease-out
         hover:scale-[1.02]
         hover:shadow-[0_8px_30px_rgba(251,191,36,0.25)]
         focus-visible:scale-[1.02] cursor-pointer" @click="emit('open', demo)">

        <div class="relative">
            <img v-if="cover" :src="cover" :alt="demo.title" class="h-40 w-full object-cover" loading="lazy" />
            <div v-else class="h-40 w-full bg-slate-100" />

            <!-- badge -->
            <div
                class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-slate-900">
                {{ demo.type === 'video' ? 'Video' : 'Imágenes' }}
            </div>

            <!-- play icon -->
            <div v-if="demo.type === 'video'" class="absolute inset-0 grid place-items-center">
                <div class="grid h-12 w-12 place-items-center rounded-full bg-white/90 shadow">
                    ▶
                </div>
            </div>
        </div>

        <div class="p-4">
            <div class="text-sm font-semibold text-slate-900 line-clamp-1">
                {{ demo.title }}
            </div>
            <div class="mt-1 text-sm text-slate-600 line-clamp-2">
                {{ demo.description }}
            </div>

            <div v-if="demo.tags?.length" class="mt-3 flex flex-wrap gap-2">
                <span v-for="t in demo.tags" :key="t"
                    class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                    {{ t }}
                </span>
            </div>
        </div>
    </button>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    demo: { type: Object, required: true },
});

// ✅ IMPORTANTE: declarar el evento
const emit = defineEmits(["open"]);

const cover = computed(() => {
    if (props.demo.cover) return props.demo.cover;
    if (props.demo.thumbnail) return props.demo.thumbnail;

    // ✅ imagen/vídeo subido (file_url desde API, ruta /api/storage/...)
    if (props.demo.file_url && (props.demo.type === "image" || props.demo.type === "video")) {
        return props.demo.file_url;
    }

    // ✅ si es youtube, pinta thumbnail
    const url = props.demo.url || "";
    const id = extractYouTubeId(url);
    if (id) return `https://img.youtube.com/vi/${id}/hqdefault.jpg`;

    const first = (props.demo.assets || []).find((a) => a?.type === "image" && a?.src);
    return first?.src ?? null;
});

function extractYouTubeId(url = "") {
    const s = String(url || "");
    const m1 = s.match(/[?&]v=([^&]+)/);
    if (m1?.[1]) return m1[1];
    const m2 = s.match(/youtu\.be\/([^?&/]+)/);
    if (m2?.[1]) return m2[1];
    const m3 = s.match(/youtube\.com\/embed\/([^?&/]+)/);
    if (m3?.[1]) return m3[1];
    return "";
}
</script>
