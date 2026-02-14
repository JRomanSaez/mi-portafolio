<template>
  <span class="infra-icon inline-flex items-center justify-center" :style="{ width: sizePx, height: sizePx }">
    <!-- Docker: contenedores azules (#2496ED) -->
    <svg v-if="type === 'docker'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-docker">
      <rect fill="#2496ED" x="4" y="4" width="6" height="6" rx="1"/>
      <rect fill="#2496ED" x="14" y="4" width="6" height="6" rx="1"/>
      <rect fill="#1E88E5" x="4" y="14" width="6" height="6" rx="1"/>
      <rect fill="#1E88E5" x="14" y="14" width="6" height="6" rx="1"/>
    </svg>
    <!-- MySQL: cilindro/database naranja -->
    <svg v-else-if="type === 'mysql'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-mysql">
      <path fill="#F29111" d="M12 3C6.5 3 2 5.5 2 8.5v7c0 3 4.5 5.5 10 5.5s10-2.5 10-5.5v-7C22 5.5 17.5 3 12 3z"/>
      <path fill="#E67E22" opacity="0.9" d="M2 15.5c0 3 4.5 5.5 10 5.5s10-2.5 10-5.5v-7c0-.5-.3-1-.8-1.4C19.2 9.5 15.8 11 12 11s-7.2-1.5-9.2-2.9C2.3 8.5 2 9 2 9.5v6z"/>
    </svg>
    <!-- Redis: logo rojo -->
    <svg v-else-if="type === 'redis'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-redis">
      <path fill="#DC382D" d="M12 2C6.5 2 4 5.5 4 8.5c0 2.2 1.5 4 4 5.5.5.3 1 .6 1.5.9.5-.3 1-.6 1.5-.9 2.5-1.5 4-3.3 4-5.5C20 5.5 17.5 2 12 2z"/>
      <path fill="#fff" opacity="0.9" d="M12 10.5c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
      <path fill="#DC382D" d="M12 16c-2.8 0-5.2 1.2-6.8 3-.4.5-.4 1.2 0 1.6.4.4 1 .4 1.4 0 1.3-1.5 3.3-2.6 5.4-2.6s4.1 1.1 5.4 2.6c.4.4 1 .4 1.4 0 .4-.4.4-1.1 0-1.6-1.6-1.8-4-3-6.8-3z"/>
    </svg>
    <!-- AWS: círculo + sonrisa naranja (#FF9900) -->
    <svg v-else-if="type === 'aws'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-aws">
      <circle fill="none" stroke="#FF9900" stroke-width="2" cx="12" cy="12" r="9"/>
      <path fill="none" stroke="#FF9900" stroke-width="2" stroke-linecap="round" d="M6 14c2 1.5 4 2.5 6 2.5s4-1 6-2.5"/>
    </svg>
    <!-- API: llave/llaves morado -->
    <svg v-else-if="type === 'api'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-api">
      <path fill="#6366F1" d="M12 2l2 4-2 4 2 4-2 4h-2l2-4-2-4 2-4-2-4h2zm-4 8l-2 4 2 4 2-4-2-4 2-4-2-4H6l-2 4 2 4-2 4 2 4h2l-2-4 2-4-2-4 2-4H8zm8 0l2 4-2 4-2-4 2-4-2-4 2-4h2l2 4-2 4 2 4-2 4h-2l2-4-2-4 2-4z"/>
    </svg>
    <!-- Server: rack gris/azul -->
    <svg v-else-if="type === 'server'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-server">
      <path fill="#475569" d="M2 4h20v5H2V4zm0 5h20v5H2V9zm0 5h20v5H2v-5z"/>
      <circle fill="#fff" cx="5" cy="6.5" r="1"/>
      <circle fill="#fff" cx="5" cy="11.5" r="1"/>
      <circle fill="#fff" cx="5" cy="16.5" r="1"/>
    </svg>
    <!-- S3: cubo naranja -->
    <svg v-else-if="type === 's3'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-s3">
      <path fill="#569A31" d="M12 2L2 7v10l10 5 10-5V7L12 2zm0 2.18l6.9 3.45L12 11.09 5.1 7.63 12 4.18zM4 8.82l7 3.5v7.36l-7-3.5V8.82zm9 10.86v-7.36l7-3.5v7.36l-7 3.5z"/>
    </svg>
    <!-- Lambda: triángulo naranja -->
    <svg v-else-if="type === 'lambda'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-lambda">
      <path fill="#FF9900" d="M11 4L3 20h4l4-8 4 8h4L13 4h-2z"/>
    </svg>
    <!-- RDS: base de datos azul -->
    <svg v-else-if="type === 'rds'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-rds">
      <path fill="#527FFF" d="M12 4C6.5 4 2 6.6 2 10v4c0 3.4 4.5 6 10 6s10-2.6 10-6v-4c0-3.4-4.5-6-10-6zm0 2c4.4 0 8 1.8 8 4s-3.6 4-8 4-8-1.8-8-4 3.6-4 8-4zm0 10c-4.4 0-8-1.8-8-4v2c0 2.2 3.6 4 8 4s8-1.8 8-4v-2c0 2.2-3.6 4-8 4z"/>
    </svg>
    <!-- Queue: barras morado -->
    <svg v-else-if="type === 'queue'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-queue">
      <path fill="#8B5CF6" d="M3 5h18v3H3V5zm0 5h18v3H3v-3zm0 5h18v3H3v-3z"/>
    </svg>
    <!-- CDN: globo azul -->
    <svg v-else-if="type === 'cdn'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-cdn">
      <path fill="#2563EB" d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0 2c1.5 0 2.9.3 4.2.9L12 10.5 7.8 4.9C9.1 4.3 10.5 4 12 4zM4 12c0-.5 0-1 .1-1.5L10 14v2c-2.2-.4-4.2-1.4-5.7-2.8L4 12zm8 8c-1.2 0-2.3-.2-3.4-.5L12 16v2c.7 0 1.3.1 2 .2V20zm4.6-3.2L14 16v-2l5.9-3.5c.1.5.1 1 .1 1.5 0 1.4-.4 2.7-1.2 3.8z"/>
    </svg>
    <!-- Generic: caja neutra -->
    <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-generic">
      <path fill="#64748B" d="M4 4h16v16H4V4zm2 2v12h12V6H6z"/>
      <path fill="#94A3B8" d="M8 8h8v2H8V8zm0 4h8v2H8v-2z"/>
    </svg>
  </span>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  type: { type: String, default: "generic" },
  size: { type: [String, Number], default: 24 },
});

const sizePx = computed(() => (typeof props.size === "number" ? `${props.size}px` : props.size));
</script>

<style scoped>
.infra-icon {
  flex-shrink: 0;
}
.infra-icon svg {
  width: 100%;
  height: 100%;
  display: block;
}
</style>
