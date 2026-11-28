<template>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <path v-for="(d, i) in paths" :key="i" :d="d" />
    </svg>
</template>

<script setup>
/**
 * Iconos de línea de los botones del panel (BRAND.md §5: «icono de línea delante»), en un solo sitio.
 */
import { computed } from "vue";

const ICONS = {
    back: ["M15 18l-6-6 6-6"],
    plus: ["M12 5v14", "M5 12h14"],
    eye: ["M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z", "M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"],
    "eye-off": ["M3 3l18 18", "M10.6 10.6a2 2 0 0 0 2.8 2.8", "M9.9 5.1A10 10 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.1 4", "M6.6 6.6C3.8 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"],
    edit: ["M12 20h9", "M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"],
    trash: ["M3 6h18", "M8 6V4h8v2", "M19 6l-1 14H6L5 6", "M10 11v6", "M14 11v6"],
    search: ["M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14z", "M21 21l-4.3-4.3"],
    save: ["M5 3h11l3 3v15H5z", "M8 3v5h8", "M8 21v-7h8v7"],
    link: ["M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1", "M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"],
    logout: ["M9 21H5V3h4", "M16 17l5-5-5-5", "M21 12H9"],
    user: ["M20 21a8 8 0 0 0-16 0", "M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"],
    upload: ["M12 16V4", "M7 9l5-5 5 5", "M4 20h16"],
    x: ["M18 6L6 18", "M6 6l12 12"],
    menu: ["M4 6h16", "M4 12h16", "M4 18h16"],
};

const props = defineProps({
    name: { type: String, required: true },
});

const paths = computed(() => ICONS[props.name] ?? []);
</script>
