<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Tu perfil</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Edita tus datos básicos. (De momento se guarda en mock)
                </p>
            </div>

            <span
                class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                <span class="h-2 w-2 rounded-full" :class="dirty ? 'bg-amber-500' : 'bg-emerald-500'"></span>
                {{ dirty ? "Cambios sin guardar" : "Actualizado" }}
            </span>
        </div>

        <form class="mt-5 space-y-4" @submit.prevent="save">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-900">Nombre</label>
                    <input v-model="form.first_name" type="text"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none ring-0 focus:border-slate-300 focus:ring-2 focus:ring-slate-200"
                        placeholder="Juan" />
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Apellidos</label>
                    <input v-model="form.last_name" type="text"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none ring-0 focus:border-slate-300 focus:ring-2 focus:ring-slate-200"
                        placeholder="Pérez" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-slate-900">Email</label>
                    <input v-model="form.email" type="email" disabled class="mt-1 w-full rounded-xl border border-slate-300
               bg-slate-200 text-slate-700
               px-3 py-2 text-sm outline-none
               cursor-not-allowed
               disabled:opacity-100" placeholder="juan@genius.dev" />
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-900">Teléfono</label>
                    <input v-model="form.phone" type="tel"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm outline-none ring-0 focus:border-slate-300 focus:ring-2 focus:ring-slate-200"
                        placeholder="+34 600 000 000" />
                </div>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-xs text-slate-500">
                    Última actualización:
                    <span class="font-medium text-slate-700">{{ lastUpdatedLabel }}</span>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 disabled:opacity-60"
                        :disabled="saving">
                        {{ saving ? "Guardando..." : "Guardar cambios" }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from "vue";

const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({
            first_name: "",
            last_name: "",
            email: "",
            phone: "",
            updated_at: null,
        }),
    },
});

const emit = defineEmits(["update:modelValue", "save"]);

const saving = ref(false);
const dirty = ref(false);

const original = ref(structuredClone(props.modelValue));
const form = reactive(structuredClone(props.modelValue));

watch(
    () => props.modelValue,
    (val) => {
        original.value = structuredClone(val);
        Object.assign(form, structuredClone(val));
        dirty.value = false;
    },
    { deep: true }
);

watch(
    form,
    () => {
        dirty.value = JSON.stringify(form) !== JSON.stringify(original.value);
        emit("update:modelValue", structuredClone(form));
    },
    { deep: true }
);

const lastUpdatedLabel = computed(() => {
    if (!props.modelValue?.updated_at) return "—";
    const d = new Date(props.modelValue.updated_at);
    return d.toLocaleString();
});

async function save() {
    saving.value = true;

    // Simulación de guardado (luego será API)
    await new Promise((r) => setTimeout(r, 350));

    const payload = {
        ...structuredClone(form),
        updated_at: new Date().toISOString(),
    };

    // “Persistimos” en el padre
    emit("save", payload);

    saving.value = false;
}
</script>
