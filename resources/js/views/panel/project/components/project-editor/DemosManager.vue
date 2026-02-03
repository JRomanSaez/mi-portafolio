<script setup>
import { ref,watch } from "vue";

const demos = defineModel({ type: Array, required: true });
const file = ref(null);

// 🔥 al cargar (y cada vez que cambie) normaliza para que el preview se dispare
watch(
    demos,
    (list) => {
        if (!Array.isArray(list)) return;

        list.forEach((d) => {
            // normaliza url (muy importante si viene de BD)
            if (typeof d.url === "string") d.url = d.url.trim();

            // si viene de BD con url, márcalo como external si no viene source
            if (!d.source && d.url) d.source = "external";
            // si viene de BD con file_path (imagen/vídeo subido), marcar como upload
            if (!d.source && d.file_path) d.source = "upload";
        });
    },
    { immediate: true, deep: true }
);

function onPickFile(e) {
    const f = e.target.files?.[0];
    if (!f) return;

    const isVideo = f.type.startsWith("video/");
    const isImage = f.type.startsWith("image/");
    if (!isVideo && !isImage) return;

    demos.value.unshift({
        id: null,
        temp_id: crypto.randomUUID?.() || String(Date.now()),
        source: "upload",
        type: isVideo ? "video" : "image",
        title: "",
        description: "",
        status: "draft",
        preview: URL.createObjectURL(f),
        url: "",
        file: f,               // ⬅️ clave
    });

    e.target.value = "";
}

function addLinkDemo() {
    demos.value.unshift({
        id: null,
        temp_id: crypto.randomUUID?.() || String(Date.now()),
        source: "external",
        type: "video",
        title: "",
        description: "",
        status: "draft",
        preview: "",
        url: "https://",
        file: null,
    });
}

function remove(demo) {
    demos.value = demos.value.filter(d =>
        demo.id ? d.id !== demo.id : d.temp_id !== demo.temp_id
    );
}

function isYoutube(url = "") {
    return /youtu\.be|youtube\.com/.test(url);
}

function youtubeId(url = "") {
    // youtu.be/ID
    const short = url.match(/youtu\.be\/([a-zA-Z0-9_-]{6,})/);
    if (short?.[1]) return short[1];

    // youtube.com/watch?v=ID
    const v = url.match(/[?&]v=([a-zA-Z0-9_-]{6,})/);
    if (v?.[1]) return v[1];

    // youtube.com/embed/ID
    const emb = url.match(/youtube\.com\/embed\/([a-zA-Z0-9_-]{6,})/);
    if (emb?.[1]) return emb[1];

    return null;
}

function externalPreview(d) {
    if (d?.source !== "external") return d.preview || "";
    const url = d.url || "";

    if (isYoutube(url)) {
        const id = youtubeId(url);
        return id ? `https://img.youtube.com/vi/${id}/hqdefault.jpg` : "";
    }

    // Loom: de momento sin thumbnail (luego lo mejoramos)
    return "";
}

/** URL para preview: local (d.preview) o guardado en storage (d.file_url desde API) */
function mediaPreviewUrl(d) {
    if (d?.preview) return d.preview;
    if (d?.file_url) return d.file_url;
    return "";
}

</script>

<template>
    <div>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Demos</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Sube imágenes o vídeos (demo local con preview). También puedes guardar links.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <input ref="file" type="file" accept="image/*,video/*" class="hidden" @change="onPickFile" />
                <button type="button" @click="file.click()"
                    class="rounded-xl bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    + Subir demo
                </button>

                <button type="button" @click="addLinkDemo"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    + Demo por URL
                </button>
            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <div v-for="d in demos" :key="d.id ?? d.temp_id" class="rounded-2xl border border-slate-200 bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <input v-model="d.title" type="text" placeholder="Título"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-900 outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                        <textarea v-model="d.description" rows="2" placeholder="Descripción"
                            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200"></textarea>

                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <select v-model="d.status"
                                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 outline-none">
                                <option value="draft">draft</option>
                                <option value="published">published</option>
                            </select>

                            <span
                                class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                                {{ d.type }}
                                <span v-if="d.source === 'external' || !!d.url">· externo</span>
                            </span>
                        </div>
                    </div>

                    <button type="button" @click="remove(d)"
                        class="shrink-0 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700 hover:bg-rose-100">
                        Borrar
                    </button>
                </div>

                <!-- ✅ preview -->
                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <!-- ✅ EXTERNAL: Youtube thumbnail (si hay url, intenta thumbnail) -->
                    <template v-if="(d.source === 'external' || !!d.url) && externalPreview(d)">
                        <img :src="externalPreview(d)" class="h-48 w-full object-cover" alt="" />
                    </template>

                    <!-- ✅ Imagen: local (preview) o guardada en storage (file_url) -->
                    <template v-else-if="d.type === 'image' && mediaPreviewUrl(d)">
                        <img :src="mediaPreviewUrl(d)" class="h-48 w-full object-cover" alt="" />
                    </template>

                    <!-- ✅ Vídeo: local (preview) o guardado en storage (file_url) -->
                    <template v-else-if="d.type === 'video' && mediaPreviewUrl(d)">
                        <video :src="mediaPreviewUrl(d)" class="h-48 w-full object-cover" controls />
                    </template>

                    <template v-else>
                        <div class="flex h-48 items-center justify-center p-6 text-center text-sm text-slate-500">
                            Sin preview (usa subida o URL)
                        </div>
                    </template>
                </div>

                <!-- ✅ botón abrir enlace -->
                <div class="mt-3" v-if="(d.source === 'external' || !!d.url) && d.url">
                    <a :href="d.url" target="_blank" rel="noopener"
                        class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Abrir enlace
                    </a>
                </div>

                <!-- ✅ URL (external): mostrar si hay url o source external -->
                <div class="mt-3" v-if="d.source === 'external' || !!d.url">
                    <label class="text-xs font-medium text-slate-600">URL</label>
                    <input v-model="d.url" type="text" placeholder="https://youtube.com/... o https://loom.com/..."
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200" />
                </div>
            </div>

            <div v-if="demos.length === 0"
                class="rounded-2xl border border-dashed border-slate-300 p-8 text-center md:col-span-2">
                <p class="text-sm font-medium text-slate-900">Sin demos</p>
                <p class="mt-1 text-sm text-slate-600">Sube imágenes o vídeos para documentar el progreso.</p>
            </div>
        </div>
    </div>
</template>
