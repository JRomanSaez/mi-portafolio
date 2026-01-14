<template>
    <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        @click.self="emit('close')">
        <div class="w-full max-w-6xl overflow-hidden rounded-3xl bg-white shadow-2xl">
            <!-- Header -->
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-6">
                <div>
                    <h3 class="text-2xl font-semibold text-slate-900">{{ demo?.title }}</h3>
                    <p v-if="demo?.description" class="mt-1 text-slate-600">
                        {{ demo.description }}
                    </p>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <span v-if="demo?.status"
                            class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ demo.status }}
                        </span>

                        <span v-if="demo?.type"
                            class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ demo.type }}
                        </span>

                        <span v-for="t in (demo?.tags || [])" :key="t"
                            class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ t }}
                        </span>
                    </div>
                </div>

                <button
                    class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                    type="button" @click="emit('close')">
                    Cerrar
                </button>
            </div>

            <!-- Body -->
            <div class="p-6">
                <!-- VIDEO -->
                <div v-if="demo?.type === 'video'" class="space-y-4">
                    <!-- 1) Direct video (mp4/webm/ogg) -->
                    <video v-if="videoMode === 'html5'" class="h-[60vh] w-full rounded-2xl bg-black object-contain"
                        controls playsinline :src="resolvedUrl" />

                    <!-- 2) YouTube/Vimeo embed -->
                    <div v-else-if="videoMode === 'embed'" class="overflow-hidden rounded-2xl bg-black">
                        <iframe class="h-[60vh] w-full" :src="embedUrl" title="Demo video" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen />
                    </div>

                    <!-- 3) Fallback: not embeddable -->
                    <div v-else class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                        <div class="text-sm font-semibold text-slate-900">
                            Este enlace no se puede reproducir embebido
                        </div>
                        <div class="mt-1 text-sm text-slate-600">
                            Algunos proveedores (Mega/Drive/Dropbox, páginas con login, etc.) bloquean iframes o
                            requieren permisos.
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a :href="resolvedUrl" target="_blank" rel="noopener noreferrer"
                                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                Abrir demo
                            </a>

                            <button type="button"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                                @click="copyLink">
                                Copiar enlace
                            </button>

                            <!-- Opcional: permitir “intentar embed” aunque pueda fallar -->
                            <button v-if="resolvedUrl" type="button"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50"
                                @click="forceIframe = !forceIframe">
                                {{ forceIframe ? "Ocultar intento embed" : "Intentar embed" }}
                            </button>
                        </div>

                        <div v-if="forceIframe" class="mt-4 overflow-hidden rounded-2xl bg-black">
                            <iframe class="h-[60vh] w-full" :src="resolvedUrl" title="Demo embed" frameborder="0"
                                allowfullscreen />
                        </div>

                        <div
                            class="mt-3 break-all rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700">
                            {{ resolvedUrl }}
                        </div>

                        <div v-if="copied" class="mt-2 text-xs font-semibold text-emerald-700">
                            Enlace copiado ✅
                        </div>
                    </div>
                </div>

                <!-- IMAGES -->
                <div v-else-if="demo?.type === 'image'" class="space-y-4">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                        <img v-if="activeImage" :src="resolveMedia(activeImage.src)"
                            :alt="activeImage.alt || demo.title" class="h-[60vh] w-full object-contain"
                            loading="lazy" />
                        <div v-else class="grid h-[60vh] place-items-center text-slate-500">
                            No hay imágenes en este demo.
                        </div>
                    </div>

                    <div v-if="images.length" class="grid grid-cols-2 gap-3 md:grid-cols-4">
                        <button v-for="(img, idx) in images" :key="img.src + idx" type="button"
                            class="group overflow-hidden rounded-2xl border border-slate-200 bg-white"
                            :class="idx === activeIndex ? 'ring-2 ring-slate-400' : 'hover:bg-slate-50'"
                            @click="activeIndex = idx">
                            <img :src="resolveMedia(img.src)" :alt="img.alt || `Imagen ${idx + 1}`"
                                class="h-28 w-full object-cover transition group-hover:scale-[1.02]" loading="lazy" />
                            <div class="p-2 text-left text-xs font-semibold text-slate-700">
                                {{ img.alt || `Imagen ${idx + 1}` }}
                            </div>
                        </button>
                    </div>
                </div>

                <!-- FALLBACK -->
                <div v-else class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-slate-700">
                    Tipo de demo no soportado: <b>{{ demo?.type }}</b>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";

const props = defineProps({
    open: { type: Boolean, default: false },
    demo: { type: Object, default: null },
});

const emit = defineEmits(["close"]);

const activeIndex = ref(0);
const forceIframe = ref(false);
const copied = ref(false);

watch(
    () => props.open,
    (v) => {
        if (v) {
            activeIndex.value = 0;
            forceIframe.value = false;
            copied.value = false;
        }
    }
);

const images = computed(() => {
    const a = props.demo?.assets;
    if (!Array.isArray(a)) return [];
    return a.filter((x) => x && x.type === "image" && x.src);
});

const activeImage = computed(() => images.value[activeIndex.value] || null);

/**
 * ✅ IMPORTANTÍSIMO:
 * - Si src es absoluta (http/https), la devolvemos tal cual.
 * - Si es relativa, asumimos /public/... y la convertimos a "/..."
 */
function resolveMedia(src) {
    if (!src) return "";
    const s = String(src).trim();
    if (/^https?:\/\//i.test(s)) return s;
    return "/" + s.replace(/^\/+/, "");
}

const resolvedUrl = computed(() => resolveMedia(props.demo?.url || ""));

const provider = computed(() => String(props.demo?.provider || "").toLowerCase());

/**
 * Determina cómo reproducir:
 * - html5: mp4/webm/ogg (o provider=mp4)
 * - embed: youtube/vimeo con embedUrl válido
 * - link: cualquier otro
 */
const videoMode = computed(() => {
    const url = resolvedUrl.value;
    if (!url) return "link";

    // si el usuario marca provider explícito
    if (provider.value === "mp4" || provider.value === "webm" || provider.value === "ogg") return "html5";

    // detectar por extensión
    if (/\.(mp4|webm|ogg)(\?|#|$)/i.test(url)) return "html5";

    // youtube/vimeo embebibles
    if (provider.value === "youtube" && extractYouTubeId(url)) return "embed";
    if (provider.value === "vimeo" && extractVimeoId(url)) return "embed";

    // heurística: aunque provider venga vacío, si parece youtube/vimeo, embebemos
    if ((/youtube\.com|youtu\.be/i.test(url)) && extractYouTubeId(url)) return "embed";
    if ((/vimeo\.com/i.test(url)) && extractVimeoId(url)) return "embed";

    return "link";
});

const embedUrl = computed(() => {
    const url = resolvedUrl.value;
    if (!url) return "";

    const yt = extractYouTubeId(url);
    if (yt) return `https://www.youtube.com/embed/${yt}`;

    const vm = extractVimeoId(url);
    if (vm) return `https://player.vimeo.com/video/${vm}`;

    return "";
});

function extractYouTubeId(url) {
    const s = String(url || "");
    const m1 = s.match(/[?&]v=([^&]+)/);               // watch?v=
    if (m1?.[1]) return m1[1];
    const m2 = s.match(/youtu\.be\/([^?&/]+)/);        // youtu.be/
    if (m2?.[1]) return m2[1];
    const m3 = s.match(/youtube\.com\/embed\/([^?&/]+)/);
    if (m3?.[1]) return m3[1];
    return "";
}

function extractVimeoId(url) {
    const s = String(url || "");
    const m = s.match(/vimeo\.com\/(\d+)/);
    return m?.[1] || "";
}

async function copyLink() {
    try {
        await navigator.clipboard.writeText(resolvedUrl.value);
        copied.value = true;
        setTimeout(() => (copied.value = false), 1500);
    } catch (e) {
        // fallback súper simple
        const ok = window.prompt("Copia este enlace:", resolvedUrl.value);
        if (ok !== null) copied.value = true;
        setTimeout(() => (copied.value = false), 1500);
    }
}
</script>
