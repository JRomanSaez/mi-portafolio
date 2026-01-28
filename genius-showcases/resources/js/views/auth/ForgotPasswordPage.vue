<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <div class="mb-6">
          <h1 class="text-2xl font-semibold text-gray-900">Recuperar contraseña</h1>
          <p class="text-sm text-gray-600 mt-1">
            Te enviaremos un enlace si el email existe.
          </p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input
              v-model.trim="email"
              type="email"
              autocomplete="email"
              required
              class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/20 focus:border-gray-400"
              placeholder="tu@email.com"
            />
          </div>

          <p v-if="success" class="text-sm text-green-700">{{ success }}</p>
          <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

          <button
            type="submit"
            :disabled="loading"
            class="w-full rounded-lg bg-gray-900 text-white py-2.5 font-medium hover:bg-gray-800 disabled:opacity-60 disabled:cursor-not-allowed"
          >
            {{ loading ? "Enviando..." : "Enviar enlace" }}
          </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
          <RouterLink :to="{ name: 'login' }" class="font-medium text-gray-900 hover:underline">
            Volver a login
          </RouterLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { ref } from "vue";

const email = ref("");
const loading = ref(false);
const error = ref("");
const success = ref("");

async function submit() {
  loading.value = true;
  error.value = "";
  success.value = "";

  try {
    await axios.get("/sanctum/csrf-cookie");
    await axios.post("/forgot-password", { email: email.value });

    success.value = "Si el email existe, te hemos enviado un enlace para restablecer la contraseña.";
  } catch (e) {
    error.value = e?.response?.data?.message || "No se pudo enviar el enlace.";
  } finally {
    loading.value = false;
  }
}
</script>
