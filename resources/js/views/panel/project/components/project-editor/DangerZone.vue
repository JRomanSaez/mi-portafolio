<template>
    <div class="gp-card p-5">
        <p class="text-sm text-ink-700">
            Eliminar el proyecto borra también sus funcionalidades, hitos, demos e infraestructura. No se puede deshacer.
        </p>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="button" @click="$emit('delete')"
                class="gp-btn gp-btn-danger">
                <UiIcon name="trash" /> Eliminar proyecto
            </button>
        </div>
    </div>
</template>

<script setup>
import UiIcon from "@/views/components/icons/UiIcon.vue";

defineEmits(["reset", "delete"]);
</script>
