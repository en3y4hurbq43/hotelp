<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import FooterHotel from '../components/FooterHotel.vue'
import { promoPorSlug } from '../data/promociones'

const route = useRoute()
const router = useRouter()
const promo = computed(() => promoPorSlug(route.params.slug))

const waLink = computed(() => {
  if (!promo.value) return '#'
  return 'https://wa.me/524497654321?text=' + encodeURIComponent(`Hola, me interesa la promoción "${promo.value.titulo}".`)
})
</script>

<template>
<div class="pub">
  <NavPublica />

  <template v-if="promo">
    <section class="prom-hero">
      <img :src="promo.foto" :alt="promo.titulo" />
      <div class="prom-hero-cap">
        <span class="prom-off">{{ promo.off }}</span>
        <h1>{{ promo.titulo }}</h1>
        <p>{{ promo.ventana }}</p>
      </div>
    </section>

    <main class="pub-contenido">
      <section class="pub-seccion" style="max-width:820px">
        <RouterLink to="/promociones" class="prom-volver">← Todas las promociones</RouterLink>
        <p class="prom-desc">{{ promo.descripcion }}</p>

        <div class="prom-2col">
          <div>
            <h2 class="prom-h2">Incluye</h2>
            <ul class="prom-lista">
              <li v-for="i in promo.incluye" :key="i">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M5 12l5 5L19 7"/></svg>
                {{ i }}
              </li>
            </ul>
          </div>
          <div>
            <h2 class="prom-h2">Condiciones</h2>
            <ul class="prom-cond">
              <li v-for="c in promo.condiciones" :key="c">{{ c }}</li>
            </ul>
          </div>
        </div>

        <div class="prom-cta">
          <p>Reserva esta promoción directamente con nuestro equipo:</p>
          <div class="prom-botones">
            <a class="pub-btn-amb" :href="waLink" target="_blank" rel="noopener">Reservar por WhatsApp</a>
            <a class="pub-btn-linea" href="tel:+524491234567">Llamar (449) 123 4567</a>
          </div>
        </div>
      </section>
    </main>
  </template>

  <div v-else class="pub-seccion" style="text-align:center;padding:80px 20px">
    <h1 style="color:var(--palma)">Promoción no encontrada</h1>
    <button class="pub-btn-linea" style="margin-top:20px" @click="router.push('/promociones')">Ver promociones</button>
  </div>

  <FooterHotel />
</div>
</template>

<style scoped>
.prom-hero { position: relative; height: 340px; overflow: hidden; }
.prom-hero img { width: 100%; height: 100%; object-fit: cover; }
.prom-hero::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(22,48,42,.85), rgba(22,48,42,.15)); }
.prom-hero-cap { position: absolute; bottom: 30px; left: 0; right: 0; text-align: center; color: #fff; z-index: 2; padding: 0 20px; }
.prom-off { display: inline-block; background: var(--ambar); color: #fff; font-weight: 700; padding: 5px 16px; border-radius: 6px; margin-bottom: 12px; }
.prom-hero-cap h1 { font-family: Fraunces, serif; font-size: clamp(1.8rem, 5vw, 2.8rem); margin: 0; }
.prom-hero-cap p { margin: 6px 0 0; opacity: .9; }
.prom-volver { color: var(--ambar); text-decoration: none; font-size: .85rem; }
.prom-desc { color: var(--tinta-suave); line-height: 1.7; margin: 18px 0 30px; font-size: 1.02rem; }
.prom-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
.prom-h2 { font-family: Fraunces, serif; font-size: 1.2rem; color: var(--palma); margin: 0 0 14px; }
.prom-lista { list-style: none; padding: 0; margin: 0; }
.prom-lista li { display: flex; align-items: center; gap: 8px; padding: 6px 0; font-size: .92rem; }
.prom-lista svg { color: var(--ambar); flex-shrink: 0; }
.prom-cond { padding-left: 18px; margin: 0; color: var(--tinta-suave); }
.prom-cond li { padding: 5px 0; font-size: .88rem; }
.prom-cta { margin-top: 34px; padding: 24px; background: var(--arena); border-radius: 14px; text-align: center; }
.prom-cta p { margin: 0 0 16px; color: var(--tinta); }
.prom-botones { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
@media (max-width: 640px) { .prom-2col { grid-template-columns: 1fr; } }
</style>
