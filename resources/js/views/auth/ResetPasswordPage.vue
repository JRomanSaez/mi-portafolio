<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute, useRouter, RouterLink } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();

const token = computed(() => route.params.token);

const email = ref(route.query.email ?? "");
const password = ref("");
const password_confirmation = ref("");

const loading = ref(false);
const error = ref("");
const success = ref("");

onMounted(async () => {
    // por si existe sesión previa
    if (!auth.initialized) await auth.fetchUser();
    if (!email.value && auth.user?.email) email.value = auth.user.email;
});

async function submit() {
    error.value = "";
    success.value = "";
    loading.value = true;

    try {
        await auth.resetPassword({
            token: token.value,
            email: email.value,
            password: password.value,
            password_confirmation: password_confirmation.value,
        });

        success.value = "Contraseña actualizada correctamente. Ya puedes iniciar sesión.";
        setTimeout(() => router.push({ name: "login" }), 900);
    } catch (e) {
        const status = e?.response?.status;
        const data = e?.response?.data;

        if (status === 422) {
            error.value =
                data?.errors?.email?.[0] ||
                data?.errors?.password?.[0] ||
                data?.errors?.token?.[0] ||
                data?.message ||
                "Revisa los campos e inténtalo de nuevo.";
        } else {
            error.value = data?.message || "No se pudo restablecer la contraseña.";
        }
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900">Restablecer contraseña</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        Introduce tu nueva contraseña para recuperar el acceso a tu cuenta.
                    </p>
                </div>

                <form class="space-y-4" @submit.prevent="submit">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nueva contraseña</label>
                        <input v-model="password" type="password" autocomplete="new-password" required
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
                            placeholder="••••••••" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Repetir contraseña</label>
                        <input v-model="password_confirmation" type="password" autocomplete="new-password" required
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
                            placeholder="••••••••" />
                    </div>

                    <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
                    <p v-if="success" class="text-sm text-green-600">{{ success }}</p>

                    <button type="submit" :disabled="loading"
                        class="w-full rounded-lg bg-gray-900 text-white py-2.5 font-medium hover:bg-gray-800 disabled:opacity-60 disabled:cursor-not-allowed">
                        {{ loading ? "Actualizando..." : "Restablecer" }}
                    </button>

                    <div class="flex items-center justify-between pt-1">
                        <RouterLink :to="{ name: 'forgot-password' }"
                            class="text-sm font-medium text-gray-900 hover:underline">
                            Pedir otro enlace
                        </RouterLink>

                        <RouterLink :to="{ name: 'login' }" class="text-sm font-medium text-gray-900 hover:underline">
                            Volver a iniciar sesión
                        </RouterLink>
                    </div>
                </form>
            </div>

            <p class="text-xs text-gray-500 mt-4 text-center">
                Si el enlace ha caducado, solicita uno nuevo desde “Pedir otro enlace”.
            </p>
        </div>
    </div>
</template>
