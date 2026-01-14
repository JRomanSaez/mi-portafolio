<template>
    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
        <h3 class="text-sm font-semibold text-rose-800">Zona peligrosa</h3>
        <p class="mt-1 text-sm text-rose-700">
            Acciones destructivas (en esta demo actúan sobre el estado local).
        </p>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="button" @click="$emit('reset')"
                class="rounded-xl border border-rose-200 bg-white px-4 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100">
                Reset cambios
            </button>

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
