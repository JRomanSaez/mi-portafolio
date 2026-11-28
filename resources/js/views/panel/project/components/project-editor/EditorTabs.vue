<template>
    <ProjectTabs class="mt-8" :tabs="tabs" :model-value="modelValue" @update:model-value="$emit('update:modelValue', $event)" />
</template>

<script setup>
/**
 * Pestañas del editor de proyecto.
 */
import ProjectTabs from "@/views/components/ProjectTabs.vue";

defineProps({ modelValue: { type: String, required: true } });
defineEmits(["update:modelValue"]);

const tabs = [
    { key: "overview", label: "Resumen" },
    { key: "features", label: "Funcionalidades" },
    { key: "milestones", label: "Hitos" },
    { key: "infra", label: "Infraestructura" },
    { key: "demos", label: "Demos" },
    { key: "questions", label: "Preguntas" },
];
</script>
