<template>
    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
        <p class="mt-1 text-sm text-rose-700">
            Desde el siguiente enlace podrás eliminar el proyecto actual.
        </p>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="button" @click="$emit('delete')"
                class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700">
                Eliminar proyecto
            </button>
        </div>
    </div>
</template>

<script setup>
defineEmits(["reset", "delete"]);
</script>
