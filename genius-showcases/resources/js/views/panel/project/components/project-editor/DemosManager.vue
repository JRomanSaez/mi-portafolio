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
            <div v-for="d in demos" :key="d.id" class="rounded-2xl border border-slate-200 bg-white p-4">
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
                            </span>
                        </div>
                    </div>

                    <button type="button" @click="remove(d.id)"
                        class="shrink-0 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700 hover:bg-rose-100">
                        Borrar
                    </button>
                </div>

                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <template v-if="d.type === 'image' && d.preview">
                        <img :src="d.preview" class="h-48 w-full object-cover" alt="" />
                    </template>

                    <template v-else-if="d.type === 'video' && d.preview">
                        <video :src="d.preview" class="h-48 w-full object-cover" controls />
                    </template>

                    <template v-else>
                        <div class="flex h-48 items-center justify-center p-6 text-center text-sm text-slate-500">
                            Sin preview (usa subida o URL)
                        </div>
                    </template>
                </div>

                <div class="mt-3" v-if="d.url">
                    <label class="text-xs font-medium text-slate-600">URL</label>
                    <input v-model="d.url" type="text"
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

<script setup>
import { ref } from "vue";

const demos = defineModel({ type: Array, required: true });
const file = ref(null);

function onPickFile(e) {
    const f = e.target.files?.[0];
    if (!f) return;

    const isVideo = f.type.startsWith("video/");
    const isImage = f.type.startsWith("image/");
    const preview = URL.createObjectURL(f);

    demos.value.push({
        id: crypto.randomUUID?.() || String(Date.now()),
        type: isVideo ? "video" : "image",
        title: "",
        description: "",
        status: "draft",
        preview,
        url: "",
    });

    e.target.value = "";
}

function addLinkDemo() {
    demos.value.push({
        id: crypto.randomUUID?.() || String(Date.now()),
        type: "video",
        title: "",
        description: "",
        status: "draft",
        preview: "",
        url: "https://",
    });
}

function remove(id) {
    demos.value = demos.value.filter((x) => x.id !== id);
}
</script>
