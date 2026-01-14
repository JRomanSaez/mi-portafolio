<template>
    <div class="infra-canvas">
        <VueFlow v-if="diagram" :nodes="nodes" :edges="edges" :default-viewport="diagram.viewport" :fit-view="true"
            :nodes-draggable="false" :nodes-connectable="false" :elements-selectable="true" :node-types="nodeTypes">
            <Background :gap="22" />
            <Controls />
        </VueFlow>

        <div v-else class="empty">No hay diagrama aún.</div>
    </div>
</template>

<script setup>
import { computed, markRaw } from "vue"
import { VueFlow } from "@vue-flow/core"
import { Background } from "@vue-flow/background"
import { Controls } from "@vue-flow/controls"

import "@vue-flow/core/dist/style.css"
import "@vue-flow/core/dist/theme-default.css"

// (Opcional) para que se vea como “cards”
import InfraNodeCard from "@/views/components/infra/InfraNodeCard.vue"

const props = defineProps({
    project: { type: Object, required: true },
})

const diagram = computed(() => props.project?.infra_diagram ?? null)

/**
 * ✅ SOLUCIÓN RÁPIDA:
 * Vue Flow solo trae tipos built-in. Si tu JSON trae types personalizados
 * (data, ops, files, etc) y no defines nodeTypes -> warning.
 * Aquí los forzamos a "default" si no tenemos nodeTypes definidos.
 */
const nodes = computed(() => diagram.value?.nodes ?? [])


const edges = computed(() => diagram.value?.edges ?? [])

/**
 * ✅ Cuando quieras el look bonito:
 * descomenta InfraNodeCard arriba y cambia nodes() para NO forzar "default".
 * Luego mapea types a tu componente.
 */
const nodeTypes = {
    client: markRaw(InfraNodeCard),
    edge: markRaw(InfraNodeCard),
    frontend: markRaw(InfraNodeCard),
    core: markRaw(InfraNodeCard),
    service: markRaw(InfraNodeCard),
    microservice: markRaw(InfraNodeCard),
    async: markRaw(InfraNodeCard),
    data: markRaw(InfraNodeCard),
    files: markRaw(InfraNodeCard),
    ops: markRaw(InfraNodeCard),
}
</script>

<style scoped>
.infra-canvas {
    height: 320px;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: white;
}

.empty {
    height: 320px;
    display: grid;
    place-items: center;
    color: #6b7280;
}
</style>
