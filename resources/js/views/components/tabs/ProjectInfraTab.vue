<!-- ProjectInfraTab.vue -->
<template>
  <div class="infra-canvas">
    <div class="toolbar">
      nodes: {{ nodes.length }} | edges: {{ edges.length }}
    </div>

    <div class="canvas">
      <VueFlow
        v-if="nodes.length"
        :nodes="nodes"
        :edges="edges"
        :nodes-draggable="false"
        :nodes-connectable="false"
        :elements-selectable="true"
        :node-types="nodeTypes"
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
import { VueFlow } from "@vue-flow/core";
import { Background } from "@vue-flow/background";
import { Controls } from "@vue-flow/controls";

import "@vue-flow/core/dist/style.css";
import "@vue-flow/core/dist/theme-default.css";

import InfraNodeCard from "@/views/components/infra/InfraNodeCard.vue";

const props = defineProps({
  infra: { type: Object, required: true }, // { nodes: [], links: [] }
});

const diagram = computed(() => props.infra ?? { nodes: [], links: [] });

// VueFlow nodes: { id, position:{x,y}, data:{...} }
const nodes = computed(() =>
  (diagram.value.nodes ?? []).map((n) => ({
    id: n.id,
    type: "service", // usa "default" si quieres probar sin nodeTypes
    position: { x: Number(n.x) || 0, y: Number(n.y) || 0 },
    data: { label: n.label, subtitle: n.id },
  }))
);

// VueFlow edges: { id, source, target }
const edges = computed(() =>
  (diagram.value.links ?? []).map((l) => ({
    id: l.id,
    source: l.from,
    target: l.to,
  }))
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
  height: 320px;
  border-radius: 16px;
  overflow: hidden;
  border: 1px solid #e5e7eb;
  background: white;
  display: flex;
  flex-direction: column;
}

.toolbar {
  padding: 8px 12px;
  font-size: 12px;
  color: #64748b;
  border-bottom: 1px solid #e5e7eb;
  flex: 0 0 auto;
}

.canvas {
  flex: 1 1 auto;
  min-height: 0; /* clave en layouts flex para que el hijo pueda medir */
}

.empty {
  height: 100%;
  display: grid;
  place-items: center;
  color: #6b7280;
}
</style>

<style>
/* IMPORTANTE: NO scoped (o usa :deep(.vue-flow) si prefieres scoped)
   Asegura que VueFlow ocupe la altura del contenedor */
.vue-flow {
  width: 100%;
  height: 100%;
}
</style>
