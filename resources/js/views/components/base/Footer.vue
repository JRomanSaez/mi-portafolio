<template>
    <footer class="bg-brand-900 text-brand-100">
        <div class="max-w-7xl mx-auto px-6 py-10">
            <div class="flex flex-col md:flex-row justify-between gap-8">

                <!-- Marca -->
                <div>
                    <BrandLogo dark />
                    <p class="mt-3 text-sm text-brand-200">
                        Sube tus proyectos y enséñalos al mundo.
                    </p>
                </div>

                <!-- Navegación + Legal -->
                <div class="flex flex-col sm:flex-row gap-8">
                    <nav class="flex flex-col gap-2 text-sm">
                        <span class="text-xs font-medium uppercase tracking-wider text-brand-300">Navegación</span>
                        <router-link to="/" class="hover:text-white transition">Inicio</router-link>
                    </nav>
                    <nav class="flex flex-col gap-2 text-sm" aria-label="Enlaces legales">
                        <span class="text-xs font-medium uppercase tracking-wider text-brand-300">Legal</span>
                        <router-link to="/aviso-legal" class="hover:text-white transition">Aviso legal</router-link>
                        <router-link to="/terminos-y-condiciones" class="hover:text-white transition">Términos y condiciones</router-link>
                        <router-link to="/politica-privacidad" class="hover:text-white transition">Política de privacidad</router-link>
                        <router-link to="/politica-cookies" class="hover:text-white transition">Política de cookies</router-link>
                    </nav>
                </div>

            </div>
        </div>

        <!-- Bottom -->
        <div class="border-t border-brand-800 text-center py-4 text-xs text-brand-300">
            © {{ year }} {{ APP_NAME }} · Todos los derechos reservados
        </div>
    </footer>
</template>

<script setup>
import BrandLogo from "@/views/components/brand/BrandLogo.vue";
import { APP_NAME } from "@/config/brand";

const year = new Date().getFullYear()
</script>
