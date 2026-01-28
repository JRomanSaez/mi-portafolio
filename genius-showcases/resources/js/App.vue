<script setup>
import NotifyToast from './views/components/base/NotifyToast.vue'
import NavBar from './views/components/base/NavBar.vue';
</script>

<template>
    <NavBar />
    <router-view />
    <NotifyToast />
</template>
