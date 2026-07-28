<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import FooterHotel from '../components/FooterHotel.vue'
import CalendarioDisponibilidad from '../components/CalendarioDisponibilidad.vue'
import { buscarPorSlug, pesos } from '../data/habitaciones'

const route = useRoute()
const router = useRouter()
const hab = computed(() => buscarPorSlug(route.params.slug))
const fotoActiva = ref(0)
</script>

<template>
<div class="pub">
  <NavPublica />

  <template v-if="hab">
    <!-- Galería tipo encabezado -->
    <section class="det-cabecera">
      <img :src="hab.galeria[fotoActiva] || hab.foto" :alt="hab.nombre" class="det-principal" />
      <div class="det-migas">
        <RouterLink to="/habitaciones">← Todas las habitaciones</RouterLink>
      </div>
    </section>

    <div class="det-thumbs" v-if="hab.galeria.length > 1">
      <button v-for="(g, i) in hab.galeria" :key="i" :class="{ activa: i === fotoActiva }" @click="fotoActiva = i">
        <img :src="g" :alt="hab.nombre + ' foto ' + (i + 1)" />
      </button>
    </div>

    <main class="pub-contenido det-cuerpo">
      <div class="det-grid">
        <!-- Info -->
        <div>
          <span class="pub-meta">{{ hab.tipo }} · Habitación {{ hab.numero }}</span>
          <h1 class="det-titulo">{{ hab.nombre }}</h1>
          <div class="det-specs">
            <span>🛏 {{ hab.camas }}</span>
            <span>📐 {{ hab.mts }} m²</span>
            <span>👤 Hasta {{ hab.personas }}</span>
          </div>
          <p class="det-desc">{{ hab.descripcion }}</p>

          <h2 class="det-h2">Equipamiento</h2>
          <ul class="det-amen">
            <li v-for="a in hab.amenidades" :key="a">
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M5 12l5 5L19 7"/></svg>
              {{ a }}
            </li>
          </ul>

          <div class="det-precio-box">
            <div><small>Tarifa por noche</small><strong>{{ pesos(hab.precio) }}</strong></div>
            <span class="det-imp">Impuestos incluidos</span>
          </div>
        </div>

        <!-- Calendario real -->
        <aside>
          <CalendarioDisponibilidad :numero="hab.numero" :precio="hab.precio" :slug="hab.slug" />
        </aside>
      </div>
    </main>
  </template>

  <div v-else class="pub-seccion" style="text-align:center;padding:80px 20px">
    <h1 style="color:var(--palma)">Habitación no encontrada</h1>
    <button class="pub-btn-linea" style="margin-top:20px" @click="router.push('/habitaciones')">Ver todas las habitaciones</button>
  </div>

  <FooterHotel />
</div>
</template>

<style scoped>
.det-cabecera { position: relative; }
.det-principal { width: 100%; height: 380px; object-fit: cover; display: block; background: var(--arena-2); }
.det-migas { position: absolute; top: 18px; left: 40px; }
.det-migas a { background: rgba(22,48,42,.8); color: #fff; text-decoration: none; font-size: .85rem; padding: 8px 14px; border-radius: 30px; backdrop-filter: blur(4px); }
.det-thumbs { max-width: 1080px; margin: -40px auto 0; padding: 0 40px; display: flex; gap: 10px; position: relative; z-index: 2; }
.det-thumbs button { border: 3px solid #fff; border-radius: 10px; overflow: hidden; cursor: pointer; padding: 0; width: 110px; height: 74px; box-shadow: 0 4px 12px rgba(28,61,51,.15); }
.det-thumbs button.activa { border-color: var(--ambar); }
.det-thumbs img { width: 100%; height: 100%; object-fit: cover; display: block; }
.det-cuerpo { max-width: 1080px; margin: 0 auto; padding: 40px; width: 100%; }
.det-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 40px; align-items: start; }
.det-titulo { font-family: Fraunces, serif; font-size: clamp(1.8rem, 4vw, 2.6rem); color: var(--palma); margin: 8px 0 16px; }
.det-specs { display: flex; gap: 20px; flex-wrap: wrap; padding: 14px 0; border-top: 1px solid var(--arena-3); border-bottom: 1px solid var(--arena-3); font-size: .9rem; color: var(--tinta); margin-bottom: 20px; }
.det-desc { color: var(--tinta-suave); line-height: 1.7; }
.det-h2 { font-family: Fraunces, serif; font-size: 1.3rem; color: var(--palma); margin: 26px 0 14px; }
.det-amen { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 8px 18px; }
.det-amen li { display: flex; align-items: center; gap: 8px; font-size: .9rem; color: var(--tinta); }
.det-amen svg { color: var(--ambar); flex-shrink: 0; }
.det-precio-box { margin-top: 26px; padding: 18px 20px; background: var(--arena); border-radius: 12px; display: flex; align-items: center; justify-content: space-between; }
.det-precio-box small { display: block; font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; color: var(--tinta-suave); }
.det-precio-box strong { font-family: Fraunces, serif; font-size: 1.6rem; color: var(--palma); }
.det-imp { font-size: .78rem; color: var(--tinta-suave); }
@media (max-width: 820px) {
  .det-principal { height: 260px; }
  .det-migas { left: 18px; }
  .det-thumbs { padding: 0 18px; }
  .det-cuerpo { padding: 30px 18px; }
  .det-grid { grid-template-columns: 1fr; }
  .det-amen { grid-template-columns: 1fr; }
}
</style>
