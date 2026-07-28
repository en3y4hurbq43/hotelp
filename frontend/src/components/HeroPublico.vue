<script setup>
defineProps({ titulo: String, subtitulo: String })
</script>

<template>
  <section class="pub-hero">
    <svg class="pub-hero-palma" viewBox="0 0 200 260" aria-hidden="true">
      <g fill="currentColor">
        <path d="M100 260 C96 180 96 120 100 60 L104 60 C108 120 108 180 104 260 Z"/>
        <path d="M100 70 C60 55 30 60 6 90 C40 78 70 80 100 92 Z"/>
        <path d="M100 66 C70 30 40 18 8 20 C42 30 66 50 100 84 Z"/>
        <path d="M100 66 C130 30 160 18 192 20 C158 30 134 50 100 84 Z"/>
        <path d="M100 70 C140 55 170 60 194 90 C160 78 130 80 100 92 Z"/>
        <path d="M100 62 C92 26 70 6 44 0 C74 20 88 40 100 78 Z"/>
        <path d="M100 62 C108 26 130 6 156 0 C126 20 112 40 100 78 Z"/>
      </g>
    </svg>
    <div class="pub-hero-texto">
      <h1>{{ titulo }}</h1>
      <p v-if="subtitulo">{{ subtitulo }}</p>
    </div>
  </section>
</template>
