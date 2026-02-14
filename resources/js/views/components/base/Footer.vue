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

                <!-- Links -->
                <nav class="flex flex-col sm:flex-row gap-4 text-sm">
                    <router-link to="/" class="hover:text-white transition">Inicio</router-link>
                    <router-link to="/aviso-legal" class="hover:text-white transition">Aviso legal</router-link>
                    <router-link to="/terminos-y-condiciones" class="hover:text-white transition">Términos y condiciones</router-link>
                    <router-link to="/politica-privacidad" class="hover:text-white transition">Privacidad</router-link>
                    <router-link to="/politica-cookies" class="hover:text-white transition">Cookies</router-link>
                </nav>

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
