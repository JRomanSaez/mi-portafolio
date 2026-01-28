<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <div class="mb-6">
          <h1 class="text-2xl font-semibold text-gray-900">Iniciar sesión</h1>
          <p class="text-sm text-gray-600 mt-1">
            Accede a tu panel para gestionar tus proyectos.
          </p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input
              v-model.trim="form.email"
              type="email"
              autocomplete="email"
              required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="tu@email.com"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Contraseña</label>
            <input
              v-model="form.password"
              type="password"
              autocomplete="current-password"
              required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="••••••••"
            />
          </div>

          <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
              <input v-model="form.remember" type="checkbox" class="rounded border-gray-300" />
              Recordarme
            </label>

            <RouterLink
              :to="{ name: 'forgot-password' }"
              class="text-sm font-medium text-gray-900 hover:underline"
            >
              Olvidé mi contraseña
            </RouterLink>
          </div>

          <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

          <button
            type="submit"
            :disabled="loading"
            class="w-full rounded-lg bg-gray-900 text-white py-2.5 font-medium hover:bg-gray-800 disabled:opacity-60 disabled:cursor-not-allowed"
          >
            {{ loading ? "Entrando..." : "Entrar" }}
          </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
          ¿No tienes cuenta?
          <RouterLink :to="{ name: 'register' }" class="font-medium text-gray-900 hover:underline">
            Crear cuenta
          </RouterLink>
        </div>
      </div>

      <p class="text-xs text-gray-500 mt-4 text-center">
        Al iniciar sesión aceptas el uso de cookies de sesión para tu autenticación.
      </p>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { reactive, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

const router = useRouter();
const route = useRoute();

const loading = ref(false);
const error = ref("");

const form = reactive({
  email: "",
  password: "",
  remember: false,
});

function sanitizeRedirect(value) {
  // Evita open-redirect: solo permitimos rutas internas
  if (!value || typeof value !== "string") return "/panel";
  return value.startsWith("/") ? value : "/panel";
}

async function submit() {
  loading.value = true;
  error.value = "";

  try {
    await axios.get("/sanctum/csrf-cookie");
    await axios.post("/login", {
      email: form.email,
      password: form.password,
      remember: form.remember,
    });

    const redirect = sanitizeRedirect(route.query.redirect);
    await router.push(redirect);
  } catch (e) {
    error.value =
      e?.response?.data?.message ||
      (e?.response?.status === 422 ? "Credenciales inválidas." : "No se pudo iniciar sesión.");
  } finally {
    loading.value = false;
  }
}
</script>
