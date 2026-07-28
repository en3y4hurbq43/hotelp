<script setup>
import { useRouter } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import HeroPublico from '../components/HeroPublico.vue'
import FooterHotel from '../components/FooterHotel.vue'
import { promociones } from '../data/promociones'

const router = useRouter()
function ver(p) { router.push('/promociones/' + p.slug) }
</script>

<template>
<div class="pub">
  <NavPublica />
  <HeroPublico titulo="Promociones" subtitulo="Tu estancia, al mejor precio" />

  <main class="pub-contenido">
    <section class="pub-seccion">
      <div class="pub-intro">
        <p>Tarifas y beneficios exclusivos al reservar directamente con nuestro equipo, por teléfono o
           WhatsApp. Sin intermediarios ni comisiones.</p>
      </div>

      <div class="promo-grid">
        <article v-for="p in promociones" :key="p.slug" class="promo-card" @click="ver(p)">
          <div class="promo-foto">
            <img :src="p.foto" :alt="p.titulo" loading="lazy" />
            <span class="promo-off">{{ p.off }}</span>
          </div>
          <div class="promo-info">
            <div class="promo-ventana">{{ p.ventana }}</div>
            <h3>{{ p.titulo }}</h3>
            <p>{{ p.resumen }}</p>
            <button class="pub-btn-linea" @click.stop="ver(p)">Ver promoción</button>
          </div>
        </article>
      </div>
    </section>
  </main>

  <FooterHotel />
</div>
</template>

<style scoped>
.promo-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; }
.promo-card { background: #fff; border: 1px solid var(--arena-3); border-radius: 16px; overflow: hidden; cursor: pointer; display: flex; transition: transform .18s ease, box-shadow .18s ease; }
.promo-card:hover { transform: translateY(-4px); box-shadow: 0 16px 36px rgba(28,61,51,.14); }
.promo-foto { position: relative; width: 42%; flex-shrink: 0; overflow: hidden; background: var(--arena-2); }
.promo-foto img { width: 100%; height: 100%; object-fit: cover; }
.promo-off { position: absolute; top: 12px; left: 12px; background: var(--ambar); color: #fff; font-weight: 700; font-size: .8rem; padding: 5px 12px; border-radius: 6px; }
.promo-info { padding: 20px; display: flex; flex-direction: column; }
.promo-ventana { color: var(--ambar); font-size: .74rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 6px; }
.promo-info h3 { font-family: Fraunces, serif; font-size: 1.25rem; color: var(--palma); margin: 0 0 8px; }
.promo-info p { color: var(--tinta-suave); font-size: .9rem; flex: 1; margin: 0 0 14px; }
@media (max-width: 820px) { .promo-grid { grid-template-columns: 1fr; } .promo-card { flex-direction: column; } .promo-foto { width: 100%; aspect-ratio: 16/9; } }
</style>
