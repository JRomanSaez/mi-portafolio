<template>
    <div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Infraestructura</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Arrastra nodos. Activa modo “Enlazar” y haz click en un nodo origen y luego destino.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="addNode()"
                    class="rounded-xl bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    + Nodo
                </button>

                <button type="button" @click="linkMode = !linkMode" class="rounded-xl px-3 py-2 text-sm font-medium"
                    :class="linkMode ? 'bg-indigo-600 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'">
                    {{ linkMode ? 'Enlazar: ON' : 'Enlazar: OFF' }}
                </button>

                <button type="button" @click="clearLinks()"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Limpiar enlaces
                </button>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
            <div ref="board" class="relative h-[520px] w-full">
                <!-- Links (SVG) -->
                <svg class="pointer-events-none absolute inset-0 h-full w-full">
                    <line v-for="l in infra.links" :key="l.id" :x1="nodeCenter(l.from).x" :y1="nodeCenter(l.from).y"
                        :x2="nodeCenter(l.to).x" :y2="nodeCenter(l.to).y" stroke="rgb(15 23 42)" stroke-width="2"
                        opacity="0.35" />
                </svg>

                <!-- Nodes -->
                <div v-for="n in infra.nodes" :key="n.id"
                    class="absolute w-44 cursor-grab select-none rounded-2xl border border-slate-200 bg-white p-3 shadow-sm active:cursor-grabbing"
                    :class="selectedForLink === n.id ? 'ring-2 ring-indigo-300' : ''"
                    :style="{ left: n.x + 'px', top: n.y + 'px' }" @mousedown="startDrag($event, n.id)"
                    @click.stop="onNodeClick(n.id)">
                    <input v-model="n.label"
                        class="w-full rounded-xl border border-slate-200 bg-white px-2 py-1 text-sm font-medium text-slate-900 outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200"
                        placeholder="Nombre del nodo" />

                    <div class="mt-2 flex items-center justify-between">
                        <span class="text-xs text-slate-500">{{ n.id }}</span>
                        <button type="button" @click.stop="removeNode(n.id)"
                            class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-100">
                            Borrar
                        </button>
                    </div>
                </div>

                <!-- helper -->
                <div
                    class="absolute bottom-3 left-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-600">
                    <div class="font-medium text-slate-900">Tips</div>
                    <div>• Arrastra nodos para reordenar</div>
                    <div>• Enlazar ON: click origen → destino</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onBeforeUnmount, ref } from "vue";

const infra = defineModel({ type: Object, required: true });
console.log(infra.value);
const board = ref(null);
const linkMode = ref(false);
const selectedForLink = ref(null);

// drag state
let draggingId = null;
let offsetX = 0;
let offsetY = 0;

function addNode() {
    infra.value.nodes.push({
        id: "n" + (infra.value.nodes.length + 1) + "-" + Date.now(),
        label: "Nuevo nodo",
        x: 60 + infra.value.nodes.length * 30,
        y: 60 + infra.value.nodes.length * 20,
    });
}

function removeNode(id) {
    infra.value.nodes = infra.value.nodes.filter((n) => n.id !== id);
    infra.value.links = infra.value.links.filter((l) => l.from !== id && l.to !== id);
    if (selectedForLink.value === id) selectedForLink.value = null;
}

function clearLinks() {
    infra.value.links = [];
    selectedForLink.value = null;
}

function onNodeClick(id) {
    if (!linkMode.value) return;

    if (!selectedForLink.value) {
        selectedForLink.value = id;
        return;
    }

    // si click mismo nodo → cancelar
    if (selectedForLink.value === id) {
        selectedForLink.value = null;
        return;
    }

    // evitar duplicados
    const exists = infra.value.links.some(
        (l) => l.from === selectedForLink.value && l.to === id
    );
    if (!exists) {
        infra.value.links.push({
            id: "l-" + Date.now(),
            from: selectedForLink.value,
            to: id,
        });
    }

    selectedForLink.value = null;
}

function startDrag(e, id) {
    // en modo enlazar, no arrastramos (para evitar confusiones)
    if (linkMode.value) return;

    draggingId = id;
    const node = infra.value.nodes.find((n) => n.id === id);
    if (!node) return;

    const rect = board.value.getBoundingClientRect();
    offsetX = e.clientX - rect.left - node.x;
    offsetY = e.clientY - rect.top - node.y;

    window.addEventListener("mousemove", onMove);
    window.addEventListener("mouseup", endDrag);
}

function onMove(e) {
    if (!draggingId) return;
    const rect = board.value.getBoundingClientRect();
    const node = infra.value.nodes.find((n) => n.id === draggingId);
    if (!node) return;

    node.x = Math.max(0, Math.min(rect.width - 180, e.clientX - rect.left - offsetX));
    node.y = Math.max(0, Math.min(rect.height - 80, e.clientY - rect.top - offsetY));
}

function endDrag() {
    draggingId = null;
    window.removeEventListener("mousemove", onMove);
    window.removeEventListener("mouseup", endDrag);
}

function nodeCenter(id) {
    const n = infra.value.nodes.find((x) => x.id === id);
    if (!n) return { x: 0, y: 0 };
    return { x: n.x + 88, y: n.y + 30 }; // centro aproximado del card
}

onBeforeUnmount(() => {
    window.removeEventListener("mousemove", onMove);
    window.removeEventListener("mouseup", endDrag);
});
</script>
