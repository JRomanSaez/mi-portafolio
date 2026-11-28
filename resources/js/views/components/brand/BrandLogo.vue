<!--
  Logotipo «Genius<strong>Projects</strong>» con el símbolo delante; `dark` lo adapta a fondos oscuros.
-->
<template>
    <span class="inline-flex items-center gap-2.5">
        <BrandMark :size="size" />
        <span class="gp-logo" :class="{ 'gp-logo--dark': dark }">Genius<strong>Projects</strong></span>
    </span>
</template>

<script setup>
import BrandMark from "./BrandMark.vue";

defineProps({
    size: { type: Number, default: 32 },
    dark: { type: Boolean, default: false },
});
</script>
