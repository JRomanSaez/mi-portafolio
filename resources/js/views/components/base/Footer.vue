<template>
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-6 py-10">
            <div class="flex flex-col md:flex-row justify-between gap-8">

                <!-- Marca -->
                <div>
                    <h3 class="text-lg font-semibold text-white">
                        Project Show
                    </h3>
                    <p class="mt-2 text-sm text-gray-400">
                        Escaparate de tus proyectos.
                    </p>
                </div>

                <!-- Navegación + Legal -->
                <div class="flex flex-col sm:flex-row gap-8">
                    <nav class="flex flex-col gap-2 text-sm">
                        <span class="text-xs font-medium uppercase tracking-wider text-gray-500">Navegación</span>
                        <router-link to="/" class="hover:text-white transition">Inicio</router-link>
                    </nav>
                    <nav class="flex flex-col gap-2 text-sm" aria-label="Enlaces legales">
                        <span class="text-xs font-medium uppercase tracking-wider text-gray-500">Legal</span>
                        <router-link to="/aviso-legal" class="hover:text-white transition">Aviso legal</router-link>
                        <router-link to="/terminos-y-condiciones" class="hover:text-white transition">Términos y condiciones</router-link>
                        <router-link to="/politica-privacidad" class="hover:text-white transition">Política de privacidad</router-link>
                        <router-link to="/politica-cookies" class="hover:text-white transition">Política de cookies</router-link>
                    </nav>
                </div>

            </div>
        </div>

        <!-- Bottom -->
        <div class="border-t border-gray-800 text-center py-4 text-xs text-gray-500">
            © {{ year }} Project Show · Todos los derechos reservados
        </div>
    </footer>
</template>

<script setup>
const year = new Date().getFullYear()
</script>
