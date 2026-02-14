<script setup>
import { onBeforeUnmount, ref, computed } from "vue";
import InfraIcon from "@/views/components/infra/InfraIcon.vue";
import { INFRA_ICONS, LINK_DIRECTIONS } from "@/config/infra";

const infra = defineModel({ type: Object, required: true });
const board = ref(null);
const linkMode = ref(false);
const selectedForLink = ref(null);
const selectedLinkId = ref(null);

// Asegurar estructura de nodos y enlaces
const nodes = computed(() => infra.value.nodes ?? []);
const links = computed(() => infra.value.links ?? []);

// drag state
let draggingId = null;
let offsetX = 0;
let offsetY = 0;

const NODE_WIDTH = 176;
const NODE_HEIGHT = 72;

function addNode() {
    if (!infra.value.nodes) infra.value.nodes = [];
    infra.value.nodes.push({
        id: "n" + (infra.value.nodes.length + 1) + "-" + Date.now(),
        label: "Nuevo nodo",
        x: 60 + infra.value.nodes.length * 30,
        y: 60 + infra.value.nodes.length * 20,
        shape: "rectangle",
        icon: "generic",
    });
}

function removeNode(id) {
    infra.value.nodes = infra.value.nodes.filter((n) => n.id !== id);
    infra.value.links = (infra.value.links ?? []).filter((l) => l.from !== id && l.to !== id);
    if (selectedForLink.value === id) selectedForLink.value = null;
}

function clearLinks() {
    infra.value.links = [];
    selectedForLink.value = null;
    selectedLinkId.value = null;
}

function ensureLinkProps(link) {
    if (link.direction == null) link.direction = "one";
    if (link.label == null) link.label = "";
    return link;
}

function onNodeClick(id) {
    if (!linkMode.value) return;

    if (!selectedForLink.value) {
        selectedForLink.value = id;
        return;
    }
    if (selectedForLink.value === id) {
        selectedForLink.value = null;
        return;
    }

    const exists = (infra.value.links ?? []).some(
        (l) => l.from === selectedForLink.value && l.to === id
    );
    if (!exists) {
        if (!infra.value.links) infra.value.links = [];
        infra.value.links.push({
            id: "l-" + Date.now(),
            from: selectedForLink.value,
            to: id,
            direction: "one",
            label: "",
        });
    }
    selectedForLink.value = null;
}

function startDrag(e, id) {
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
    node.x = Math.max(0, Math.min(rect.width - NODE_WIDTH, e.clientX - rect.left - offsetX));
    node.y = Math.max(0, Math.min(rect.height - NODE_HEIGHT, e.clientY - rect.top - offsetY));
}

function endDrag() {
    draggingId = null;
    window.removeEventListener("mousemove", onMove);
    window.removeEventListener("mouseup", endDrag);
}

function nodeCenter(id) {
    const n = infra.value.nodes.find((x) => x.id === id);
    if (!n) return { x: 0, y: 0 };
    return { x: n.x + NODE_WIDTH / 2, y: n.y + NODE_HEIGHT / 2 };
}

function linkMidpoint(link) {
    const from = nodeCenter(link.from);
    const to = nodeCenter(link.to);
    return { x: (from.x + to.x) / 2, y: (from.y + to.y) / 2 };
}

function selectLink(id) {
    selectedLinkId.value = selectedLinkId.value === id ? null : id;
}

const selectedLinkObj = computed(() => {
    if (!selectedLinkId.value) return null;
    return (infra.value.links ?? []).find((l) => l.id === selectedLinkId.value) ?? null;
});

onBeforeUnmount(() => {
    window.removeEventListener("mousemove", onMove);
    window.removeEventListener("mouseup", endDrag);
});
</script>

<template>
    <div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Diagrama de arquitectura</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Elige el icono de cada nodo (MySQL, AWS, Redis…). Flechas unidireccionales o bidireccionales y texto en las flechas.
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

        <!-- Panel edición enlace seleccionado -->
        <div v-if="selectedLinkObj" class="mt-4 flex flex-wrap items-center gap-3 rounded-xl border border-indigo-200 bg-indigo-50/50 p-3">
            <span class="text-sm font-medium text-slate-700">Enlace seleccionado</span>
            <input v-model="selectedLinkObj.label" type="text" placeholder="Texto en la flecha (ej. HTTPS, gRPC)"
                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200" />
            <select v-model="selectedLinkObj.direction" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm outline-none focus:border-indigo-400">
                <option v-for="d in LINK_DIRECTIONS" :key="d.value" :value="d.value">{{ d.label }}</option>
            </select>
            <button type="button" @click="selectedLinkId = null"
                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-700 hover:bg-slate-100">
                Cerrar
            </button>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
            <div ref="board" class="relative h-[520px] w-full">
                <!-- SVG: flechas y etiquetas -->
                <svg class="pointer-events-none absolute inset-0 h-full w-full overflow-visible">
                    <defs>
                        <marker id="arrow-end" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                            <path d="M0,0 L0,6 L9,3 z" fill="rgb(15 23 42)" opacity="0.7" />
                        </marker>
                        <marker id="arrow-start" markerWidth="10" markerHeight="10" refX="0" refY="3" orient="auto">
                            <path d="M9,0 L9,6 L0,3 z" fill="rgb(15 23 42)" opacity="0.7" />
                        </marker>
                    </defs>
                    <g v-for="l in links" :key="l.id">
                        <line
                            :x1="nodeCenter(ensureLinkProps(l).from).x"
                            :y1="nodeCenter(l.from).y"
                            :x2="nodeCenter(l.to).x"
                            :y2="nodeCenter(l.to).y"
                            stroke="rgb(15 23 42)"
                            stroke-width="2"
                            opacity="0.5"
                            :marker-end="'url(#arrow-end)'"
                            :marker-start="ensureLinkProps(l).direction === 'both' ? 'url(#arrow-start)' : undefined"
                        />
                        <text
                            v-if="ensureLinkProps(l).label"
                            :x="linkMidpoint(l).x"
                            :y="linkMidpoint(l).y"
                            text-anchor="middle"
                            dominant-baseline="middle"
                            style="pointer-events: none; font-size: 11px; font-weight: 600; fill: rgb(51 65 85);"
                        >{{ l.label }}</text>
                    </g>
                </svg>

                <!-- Área clickeable en enlaces para seleccionar (invisible, encima del SVG) -->
                <svg class="absolute inset-0 h-full w-full overflow-visible" style="pointer-events: auto;">
                    <g v-for="l in links" :key="'hit-' + l.id" @click.stop="selectLink(l.id)">
                        <line
                            :x1="nodeCenter(l.from).x"
                            :y1="nodeCenter(l.from).y"
                            :x2="nodeCenter(l.to).x"
                            :y2="nodeCenter(l.to).y"
                            stroke="transparent"
                            stroke-width="16"
                        />
                    </g>
                </svg>

                <!-- Nodos: solo icono + nombre + borrar (sin selector de forma) -->
                <div
                    v-for="n in nodes"
                    :key="n.id"
                    class="absolute flex w-44 cursor-grab select-none flex-col rounded-xl border border-slate-200 bg-white p-3 shadow-sm active:cursor-grabbing"
                    :class="selectedForLink === n.id ? 'ring-2 ring-indigo-300' : ''"
                    :style="{ left: n.x + 'px', top: n.y + 'px' }"
                    @mousedown="startDrag($event, n.id)"
                    @click.stop="onNodeClick(n.id)"
                >
                    <div class="flex items-center gap-2">
                        <InfraIcon :type="n.icon ?? 'generic'" :size="24" class="shrink-0" />
                        <input
                            v-model="n.label"
                            type="text"
                            class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-sm font-medium text-slate-900 outline-none focus:border-slate-300 focus:ring-2 focus:ring-slate-200"
                            placeholder="Nombre"
                        />
                    </div>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-1">
                        <select
                            v-model="n.icon"
                            class="rounded border border-slate-200 bg-white px-2 py-1 text-xs text-slate-600 outline-none focus:border-slate-300"
                            @click.stop
                        >
                            <option v-for="i in INFRA_ICONS" :key="i.value" :value="i.value">{{ i.label }}</option>
                        </select>
                        <button
                            type="button"
                            @click.stop="removeNode(n.id)"
                            class="rounded border border-rose-200 bg-rose-50 px-2 py-0.5 text-[11px] font-medium text-rose-700 hover:bg-rose-100"
                        >
                            Borrar
                        </button>
                    </div>
                </div>

                <div class="absolute bottom-3 left-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-600">
                    <div class="font-medium text-slate-900">Tips</div>
                    <div>• Arrastra nodos para mover</div>
                    <div>• Enlazar ON: click origen → destino</div>
                    <div>• Click en una flecha para escribir texto y elegir dirección (↔ / →)</div>
                </div>
            </div>
        </div>
    </div>
</template>
