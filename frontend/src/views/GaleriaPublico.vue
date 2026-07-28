<script setup>
import NavPublica from '../components/NavPublica.vue'
import HeroPublico from '../components/HeroPublico.vue'
import FooterHotel from '../components/FooterHotel.vue'

const fotos = [
  { img: 'https://images.pexels.com/photos/1004409/pexels-photo-1004409.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Fachada e ingreso' },
  { img: 'https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Alberca climatizada' },
  { img: 'https://images.pexels.com/photos/271639/pexels-photo-271639.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Suite Palma Real' },
  { img: 'https://images.pexels.com/photos/1743229/pexels-photo-1743229.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Habitación doble' },
  { img: 'https://images.pexels.com/photos/262978/pexels-photo-262978.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Restaurante La Palapa' },
  { img: 'https://images.pexels.com/photos/2306281/pexels-photo-2306281.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Salón Las Palmas' },
  { img: 'https://images.pexels.com/photos/262048/pexels-photo-262048.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Junior Suite' },
  { img: 'https://images.pexels.com/photos/169190/pexels-photo-169190.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Terraza Jardín' },
  { img: 'https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg?auto=compress&cs=tinysrgb&w=800', cap: 'Habitación sencilla' }
]
</script>

<template>
<div class="pub">
  <NavPublica />
  <HeroPublico titulo="Galería" subtitulo="Un recorrido por el hotel" />

  <main class="pub-contenido">
    <section class="pub-seccion">
      <div class="pub-galeria">
        <figure v-for="f in fotos" :key="f.img">
          <img :src="f.img" :alt="f.cap" loading="lazy" />
          <figcaption>{{ f.cap }}</figcaption>
        </figure>
      </div>
    </section>
  </main>

  <FooterHotel />
</div>
</template>
