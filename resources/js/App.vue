<script setup>
import NotifyToast from './views/components/base/NotifyToast.vue'
import NavBar from './views/components/base/NavBar.vue';
import Footer from './views/components/base/Footer.vue';
</script>

<template>
    <NavBar />
    <router-view />
    <NotifyToast />
    <Footer />
</template>
