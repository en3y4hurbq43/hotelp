<script setup>
import { useRouter } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import HeroPublico from '../components/HeroPublico.vue'
import FooterHotel from '../components/FooterHotel.vue'

const router = useRouter()

const espacios = [
  { t: 'Salón Las Palmas', cap: 'Hasta 150 personas',
    img: 'https://images.pexels.com/photos/2306281/pexels-photo-2306281.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Nuestro salón principal, con luz natural, techos altos y equipo audiovisual completo. Perfecto para bodas, XV años y conferencias. El restaurante La Palapa se encarga del banquete con menús a la medida.' },
  { t: 'Terraza Jardín', cap: 'Hasta 80 personas',
    img: 'https://images.pexels.com/photos/169190/pexels-photo-169190.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Un espacio al aire libre rodeado de palmas, ideal para cocteles, brindis y celebraciones al atardecer. Iluminación cálida y ambiente relajado en pleno centro.' },
  { t: 'Sala Ejecutiva', cap: 'Hasta 40 personas',
    img: 'https://images.pexels.com/photos/159805/meeting-modern-room-conference-159805.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Pensada para juntas directivas, capacitaciones y reuniones de trabajo. Mesa de herradura, pantalla, videoconferencia y servicio de coffee break durante toda la jornada.' }
]
</script>

<template>
<div class="pub">
  <NavPublica />
  <HeroPublico titulo="Eventos" subtitulo="Espacios con alma para cada celebración" />

  <main class="pub-contenido">
    <section class="pub-seccion">
      <div class="pub-intro">
        <p>Celebra juntas de trabajo, conferencias o eventos sociales en espacios pensados al detalle,
           con tecnología moderna y el servicio que hace memorable cada ocasión.</p>
      </div>

      <article v-for="(e, i) in espacios" :key="e.t" class="pub-bloque" :class="{ inv: i % 2 === 1 }">
        <img :src="e.img" :alt="e.t" loading="lazy" />
        <div class="pub-bloque-texto">
          <div class="pub-meta">{{ e.cap }}</div>
          <h2>{{ e.t }}</h2>
          <p>{{ e.d }}</p>
          <button class="pub-btn-linea" @click="router.push('/contacto')">Cotizar este espacio</button>
        </div>
      </article>

      <h2 style="text-align:center;margin:44px 0 18px;color:var(--palma);font-family:Fraunces,serif">Capacidades por montaje</h2>
      <table class="pub-tabla">
        <thead><tr><th>Montaje</th><th>Salón Las Palmas</th><th>Terraza Jardín</th><th>Sala Ejecutiva</th></tr></thead>
        <tbody>
          <tr><td>Auditorio</td><td>150</td><td>80</td><td>40</td></tr>
          <tr><td>Banquete</td><td>120</td><td>60</td><td>—</td></tr>
          <tr><td>Escuela</td><td>80</td><td>40</td><td>30</td></tr>
          <tr><td>Herradura</td><td>50</td><td>—</td><td>25</td></tr>
        </tbody>
      </table>

      <div class="ev-cta">
        <div>
          <h2>¿Planeas un evento?</h2>
          <p>Cuéntanos qué tienes en mente y armamos una propuesta a tu medida.</p>
        </div>
        <button class="pub-btn-amb" @click="router.push('/contacto')">Solicitar cotización</button>
      </div>
    </section>
  </main>

  <FooterHotel />
</div>
</template>

<style scoped>
.ev-cta { margin: 40px 0 20px; padding: 30px; background: var(--palma); border-radius: 18px; color: #fff; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
.ev-cta h2 { font-family: Fraunces, serif; margin: 0 0 6px; }
.ev-cta p { margin: 0; color: #c6d6ca; }
</style>
