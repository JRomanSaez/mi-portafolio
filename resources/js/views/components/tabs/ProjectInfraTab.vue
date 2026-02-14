<!-- ProjectInfraTab.vue -->
<template>
  <div class="infra-canvas">
    <div class="canvas">
      <VueFlow
        v-if="nodes.length"
        :nodes="nodes"
        :edges="edges"
        :nodes-draggable="false"
        :nodes-connectable="false"
        :elements-selectable="true"
        :node-types="nodeTypes"
        :default-edge-options="defaultEdgeOptions"
        default-marker-color="#475569"
        @init="onInit"
      >
        <Background :gap="22" />
        <Controls />
      </VueFlow>

      <div v-else class="empty">No hay diagrama aún.</div>
    </div>
  </div>
</template>

<script setup>
import { computed, markRaw, nextTick, ref, watch } from "vue";
import { VueFlow, MarkerType } from "@vue-flow/core";
import { Background } from "@vue-flow/background";
import { Controls } from "@vue-flow/controls";

import "@vue-flow/core/dist/style.css";
import "@vue-flow/core/dist/theme-default.css";

import InfraNodeCard from "@/views/components/infra/InfraNodeCard.vue";

const props = defineProps({
  infra: { type: Object, required: true }, // { nodes: [], links: [] }
});

const diagram = computed(() => props.infra ?? { nodes: [], links: [] });

// Opciones por defecto para que las flechas se vean (markerEnd con MarkerType)
const defaultEdgeOptions = {
  type: "default",
  markerEnd: MarkerType.Arrow,
  style: { stroke: "#475569", strokeWidth: 2 },
  labelStyle: { fontSize: 12, fontWeight: 600, fill: "#334155" },
  labelBgStyle: { fill: "#fff", fillOpacity: 0.9 },
  labelBgPadding: [6, 4],
  labelBgBorderRadius: 4,
};

// VueFlow nodes: { id, position:{x,y}, data:{ label, subtitle, shape, icon } }
const nodes = computed(() =>
  (diagram.value.nodes ?? []).map((n) => ({
    id: n.id,
    type: "service",
    position: { x: Number(n.x) || 0, y: Number(n.y) || 0 },
    data: {
      label: n.label,
      subtitle: n.id,
      shape: n.shape ?? "rectangle",
      icon: n.icon ?? "generic",
    },
  }))
);

// VueFlow edges: flechas uni/bi con MarkerType para que se vean
const edges = computed(() =>
  (diagram.value.links ?? []).map((l) => {
    const direction = l.direction ?? "one";
    return {
      id: l.id,
      source: l.from,
      target: l.to,
      label: l.label ? String(l.label) : undefined,
      type: "default",
      markerEnd: MarkerType.Arrow,
      markerStart: direction === "both" ? MarkerType.Arrow : undefined,
      style: { stroke: "#475569", strokeWidth: 2 },
      labelStyle: { fontSize: 12, fontWeight: 600, fill: "#334155" },
      labelBgStyle: { fill: "#fff", fillOpacity: 0.95 },
      labelBgPadding: [6, 4],
      labelBgBorderRadius: 4,
    };
  })
);

const nodeTypes = {
  service: markRaw(InfraNodeCard),
  default: markRaw(InfraNodeCard),
};

// VueFlow instance (para fitView cuando carga async)
const vf = ref(null);

function onInit(instance) {
  vf.value = instance;
  nextTick(() => vf.value?.fitView?.({ padding: 0.2 }));
}

// Re-encuadrar cuando llegan nodos (fetch async)
watch(
  () => nodes.value.length,
  async (len) => {
    if (!len || !vf.value) return;
    await nextTick();
    // pequeño defer por si el contenedor aún no tiene medidas
    setTimeout(() => vf.value?.fitView?.({ padding: 0.2 }), 0);
  }
);
</script>

<style scoped>
.infra-canvas {
  height: 400px;
  border-radius: 16px;
  overflow: hidden;
  border: 1px solid #e2e8f0;
  background: #fafafa;
  display: flex;
  flex-direction: column;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
}

.canvas {
  flex: 1 1 auto;
  min-height: 0;
}

.empty {
  height: 100%;
  display: grid;
  place-items: center;
  color: #6b7280;
}
</style>

<style>
.vue-flow {
  width: 100%;
  height: 100%;
}
/* Nodos: icono + texto tipo Draw.io */
.vue-flow .vue-flow__node {
  padding: 0;
  border: none;
  background: transparent;
}
.vue-flow .vue-flow__node-default,
.vue-flow .vue-flow__node-service {
  border: none;
  background: transparent;
  box-shadow: none;
}
/* Enlaces: línea visible y flechas */
.vue-flow .vue-flow__edge-path {
  stroke: #475569;
  stroke-width: 2;
}
/* Flechas (markers) visibles */
.vue-flow .vue-flow__arrowhead {
  stroke: #475569;
}
.vue-flow .vue-flow__edge-text {
  font-size: 12px;
  font-weight: 600;
  fill: #334155;
}
.vue-flow .vue-flow__edge-textbg {
  fill: #fff;
  fill-opacity: 0.95;
}
</style>
