<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import HeroPublico from '../components/HeroPublico.vue'
import FooterHotel from '../components/FooterHotel.vue'
import { habitaciones, pesos } from '../data/habitaciones'

const router = useRouter()
const filtro = ref('Todas')
const tipos = ['Todas', 'Sencilla', 'Doble', 'Suite']

const lista = computed(() =>
  filtro.value === 'Todas' ? habitaciones : habitaciones.filter(h => h.tipo === filtro.value)
)

function ver(h) { router.push('/habitaciones/' + h.slug) }
</script>

<template>
<div class="pub">
  <NavPublica />
  <HeroPublico titulo="Habitaciones" subtitulo="Clásicas, confortables y llenas de calma" />

  <main class="pub-contenido">
    <section class="pub-seccion">
      <div class="pub-intro">
        <p>Nuestras {{ habitaciones.length }} habitaciones combinan el encanto del centro de Aguascalientes
           con el confort y la privacidad que necesitas. Todas son 100% libres de humo.</p>
        <span class="pub-nota">Check-in 15:00 hrs · Check-out 12:00 hrs</span>
      </div>

      <!-- Filtro por tipo -->
      <div class="hab-filtros">
        <button v-for="t in tipos" :key="t" :class="{ activo: filtro === t }" @click="filtro = t">{{ t }}</button>
      </div>

      <!-- Rejilla de habitaciones -->
      <div class="hab-grid">
        <article v-for="h in lista" :key="h.slug" class="hab-card" @click="ver(h)">
          <div class="hab-foto">
            <img :src="h.foto" :alt="h.nombre" loading="lazy" />
            <span class="hab-tag">{{ h.tipo }}</span>
          </div>
          <div class="hab-info">
            <h3>{{ h.nombre }}</h3>
            <p class="hab-resumen">{{ h.resumen }}</p>
            <div class="hab-specs">{{ h.mts }} m² · {{ h.camas }} · Hasta {{ h.personas }}</div>
            <div class="hab-pie">
              <div><small>Desde</small> <strong>{{ pesos(h.precio) }}</strong><span>/noche</span></div>
              <span class="hab-ver">Ver detalle →</span>
            </div>
          </div>
        </article>
      </div>
    </section>
  </main>

  <FooterHotel />
</div>
</template>

<style scoped>
.hab-filtros { display: flex; gap: 8px; justify-content: center; margin-bottom: 30px; flex-wrap: wrap; }
.hab-filtros button { background: #fff; border: 1px solid var(--arena-3); color: var(--tinta); padding: 8px 20px; border-radius: 30px; cursor: pointer; font: inherit; font-size: .85rem; }
.hab-filtros button:hover { border-color: var(--palma); }
.hab-filtros button.activo { background: var(--palma); color: #fff; border-color: var(--palma); }
.hab-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
.hab-card { background: #fff; border: 1px solid var(--arena-3); border-radius: 14px; overflow: hidden; cursor: pointer; display: flex; flex-direction: column; transition: transform .18s ease, box-shadow .18s ease; }
.hab-card:hover { transform: translateY(-4px); box-shadow: 0 16px 36px rgba(28,61,51,.14); }
.hab-foto { position: relative; aspect-ratio: 4/3; overflow: hidden; background: var(--arena-2); }
.hab-foto img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s ease; }
.hab-card:hover .hab-foto img { transform: scale(1.05); }
.hab-tag { position: absolute; top: 12px; left: 12px; background: rgba(22,48,42,.85); color: #fff; font-size: .72rem; font-weight: 600; padding: 4px 12px; border-radius: 30px; text-transform: uppercase; letter-spacing: .05em; }
.hab-info { padding: 18px 20px 20px; display: flex; flex-direction: column; flex: 1; }
.hab-info h3 { font-family: Fraunces, serif; font-size: 1.2rem; color: var(--palma); margin: 0 0 6px; }
.hab-resumen { color: var(--tinta-suave); font-size: .88rem; margin: 0 0 10px; flex: 1; }
.hab-specs { font-size: .76rem; color: var(--ambar); font-weight: 600; text-transform: uppercase; letter-spacing: .03em; margin-bottom: 14px; }
.hab-pie { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--arena-3); padding-top: 14px; }
.hab-pie small { font-size: .7rem; color: var(--tinta-suave); text-transform: uppercase; }
.hab-pie strong { font-family: Fraunces, serif; font-size: 1.2rem; color: var(--palma); }
.hab-pie span { color: var(--tinta-suave); font-size: .8rem; }
.hab-ver { color: var(--ambar); font-size: .82rem; font-weight: 600; }
@media (max-width: 820px) { .hab-grid { grid-template-columns: 1fr; } }
@media (min-width: 821px) and (max-width: 1040px) { .hab-grid { grid-template-columns: repeat(2, 1fr); } }
</style>
