<template>
    <!-- Estilo Draw.io: icono grande + nombre del nodo (ej. Docker → Ia service) -->
    <div class="infra-node-drawio flex items-center gap-3 rounded-lg border border-slate-300/80 bg-white px-3 py-2 shadow-sm">
        <InfraIcon :type="data?.icon ?? 'generic'" :size="36" class="shrink-0" />
        <span class="text-sm font-semibold text-slate-800 truncate max-w-[140px]">{{ data?.label || 'Nodo' }}</span>
    </div>
</template>

<script setup>
import InfraIcon from "@/views/components/infra/InfraIcon.vue";

defineProps({ data: Object });
</script>

<style scoped>
.infra-node-drawio {
    min-width: fit-content;
    max-width: 180px;
}
</style>
