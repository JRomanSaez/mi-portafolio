<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Demos</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Ejemplos visuales del proyecto: vídeos, pantallas, flujos y capturas.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span class="text-slate-500">Total</span>
                    <span class="ml-2 font-semibold text-slate-900">{{ filteredDemos.length }}</span>
                </div>

                <select v-model="group"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                    <option value="all">Todos los grupos</option>
                    <option v-for="g in availableGroups" :key="g" :value="g">{{ g }}</option>
                </select>

                <select v-model="type"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:ring-2 focus:ring-slate-300">
                    <option value="all">Todos</option>
                    <option value="video">Video</option>
                    <option value="image">Imágenes</option>
                </select>
            </div>
        </div>

        <!-- Grid -->
        <div v-if="filteredDemos.length" class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3">
            <DemoCard v-for="d in filteredDemos" :key="d.id" :demo="d" @open="openDemo" />
        </div>

        <div v-else class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center">
            <div class="text-sm font-semibold text-slate-900">No hay demos</div>
            <div class="mt-1 text-sm text-slate-600">Cambia filtros o añade demos al mock.</div>
        </div>

        <!-- Modal player -->
        <DemoPlayer :open="isOpen" :demo="activeDemo" @close="closeDemo" />
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import DemoCard from "../demos/DemoCard.vue";
import DemoPlayer from "../demos/DemoPlayer.vue";

const props = defineProps({
    project: { type: Object, required: true },
});

const type = ref("all");
const group = ref("all");

// ✅ ESTO ES LO QUE TE FALTABA
const isOpen = ref(false);
const activeDemo = ref(null);

const demos = computed(() => props.project?.demos ?? []);

const availableGroups = computed(() => {
    const set = new Set();
    demos.value.forEach((d) => {
        (d.tags || []).forEach((t) => set.add(t));
    });
    return Array.from(set).sort((a, b) => a.localeCompare(b));
});

const filteredDemos = computed(() => {
    let list = [...demos.value];

    if (type.value !== "all") list = list.filter((d) => d.type === type.value);
    if (group.value !== "all") list = list.filter((d) => (d.tags || []).includes(group.value));

    list.sort((a, b) => (a.order ?? 9999) - (b.order ?? 9999));
    return list;
});

function openDemo(demo) {
    activeDemo.value = demo;
    isOpen.value = true;
}

function closeDemo() {
    isOpen.value = false;
    activeDemo.value = null;
}
</script>
