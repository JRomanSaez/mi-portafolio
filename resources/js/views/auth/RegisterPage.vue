<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <div class="mb-6">
          <h1 class="text-2xl font-semibold text-gray-900">Crear cuenta</h1>
          <p class="text-sm text-gray-600 mt-1">Crea tu perfil para publicar proyectos.</p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
          <div>
            <label class="block text-sm font-medium text-gray-700">Nombre</label>
            <input v-model.trim="form.name" type="text" autocomplete="name" required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="Tu nombre" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Apellidos</label>
            <input v-model.trim="form.lastname" type="text" autocomplete="lastname" required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="Apellidos" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Apodo|Username</label>
            <input v-model.trim="form.username" type="text" autocomplete="username" required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="john_doe" />
            <small class="text-xs text-gray-500">Solo letras, numeros y guiones.</small>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input v-model.trim="form.email" type="email" autocomplete="email" required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="tu@email.com" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Contraseña</label>
            <input v-model="form.password" type="password" autocomplete="new-password" required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="••••••••" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Confirmar contraseña</label>
            <input v-model="form.password_confirmation" type="password" autocomplete="new-password" required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="••••••••" />
          </div>

          <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

          <button type="submit" :disabled="loading"
            class="w-full rounded-lg bg-gray-900 text-white py-2.5 font-medium hover:bg-gray-800 disabled:opacity-60 disabled:cursor-not-allowed">
            {{ loading ? "Creando..." : "Crear cuenta" }}
          </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
          ¿Ya tienes cuenta?
          <RouterLink :to="{ name: 'login' }" class="font-medium text-gray-900 hover:underline">
            Inicia sesión
          </RouterLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const router = useRouter();
const auth = useAuthStore();

const loading = ref(false);
const error = ref("");

const form = reactive({
  name: "",
  lastname: "",
  username: "",
  email: "",
  password: "",
  password_confirmation: "",
});

function firstValidationError(errors) {
  if (!errors) return "Datos inválidos.";
  const key = Object.keys(errors)[0];
  return errors[key]?.[0] || "Datos inválidos.";
}

function sanitizeRedirect(value) {
  if (!value || typeof value !== "string") return "/panel";
  if (!value.startsWith("/")) return "/panel";
  if (value.startsWith("/login") || value.startsWith("/register")) return "/panel";
  return value;
}

async function submit() {
  loading.value = true;
  error.value = "";

  try {
    await auth.register(form);

    const stored = sessionStorage.getItem("redirect_after_login");
    sessionStorage.removeItem("redirect_after_login");

    await router.push(sanitizeRedirect(stored));
  } catch (e) {
    if (e?.response?.status === 422) {
      error.value = firstValidationError(e.response.data?.errors);
    } else {
      error.value = e?.response?.data?.message || "No se pudo crear la cuenta.";
    }
  } finally {
    loading.value = false;
  }
}
</script>
