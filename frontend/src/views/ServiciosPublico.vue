<script setup>
import NavPublica from '../components/NavPublica.vue'
import HeroPublico from '../components/HeroPublico.vue'
import FooterHotel from '../components/FooterHotel.vue'

const servicios = [
  { t: 'Restaurante La Palapa', img: 'https://images.pexels.com/photos/262978/pexels-photo-262978.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Un espacio fresco bajo las palmas donde se sirven desayunos a la carta, menú del día en comidas y una selección de cócteles y botanas tradicionales por la tarde. Abierto de 7:00 a 22:00.' },
  { t: 'Alberca climatizada', img: 'https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Nada o descansa en camastros rodeados de palmas. Toallas de cortesía en recepción y área de sombra. Abierta todos los días de 8:00 a 20:00.' },
  { t: 'Salón Las Palmas', img: 'https://images.pexels.com/photos/2306281/pexels-photo-2306281.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Un salón versátil para juntas de trabajo, XV años y bodas, con equipo audiovisual y montajes a la medida. Pide una cotización en recepción.' },
  { t: 'Room service y lavandería', img: 'https://images.pexels.com/photos/6489663/pexels-photo-6489663.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Servicio a la habitación de 7:00 a 22:00 con el menú del restaurante, y lavandería y tintorería con entrega al día siguiente.' },
  { t: 'Estacionamiento y consigna', img: 'https://images.pexels.com/photos/1004409/pexels-photo-1004409.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Estacionamiento techado sin costo para huéspedes y consigna de equipaje el día de tu salida, para que aproveches la ciudad sin cargar maletas.' },
  { t: 'Recepción 24 horas', img: 'https://images.pexels.com/photos/6969831/pexels-photo-6969831.jpeg?auto=compress&cs=tinysrgb&w=1200',
    d: 'Nuestro equipo está disponible a cualquier hora para tu registro, coordinar taxis y traslados al aeropuerto, o ayudarte con recomendaciones de la ciudad.' }
]
</script>

<template>
<div class="pub">
  <NavPublica />
  <HeroPublico titulo="Servicios" subtitulo="Comodidad y atención para una estancia sin preocupaciones" />

  <main class="pub-contenido">
    <section class="pub-seccion">
      <div class="pub-intro">
        <p>Tanto si nos visitas por negocios como por descanso, en Hotel Las Palmas encontrarás todo lo
           necesario para una estancia cómoda, auténtica y sin pendientes.</p>
      </div>

      <article v-for="(s, i) in servicios" :key="s.t" class="pub-bloque" :class="{ inv: i % 2 === 1 }">
        <img :src="s.img" :alt="s.t" loading="lazy" />
        <div class="pub-bloque-texto">
          <h2>{{ s.t }}</h2>
          <p>{{ s.d }}</p>
        </div>
      </article>
    </section>
  </main>

  <FooterHotel />
</div>
</template>
