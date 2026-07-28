<script setup>
import NavPublica from '../components/NavPublica.vue'
import HeroPublico from '../components/HeroPublico.vue'
import FooterHotel from '../components/FooterHotel.vue'
</script>

<template>
<div class="pub">
  <NavPublica />
  <HeroPublico titulo="Contacto" subtitulo="Donde empieza todo" />

  <main class="pub-contenido">
    <section class="pub-seccion">
      <div class="pub-2col">
        <div>
          <div class="pub-intro" style="text-align:left;margin:0 0 22px;max-width:none">
            <p>Estamos en pleno centro de Aguascalientes, a pasos de los principales atractivos y con
               conexión fácil al aeropuerto y la central de autobuses. Nuestro equipo de recepción
               confirma tu reservación por teléfono o WhatsApp, sin intermediarios.</p>
          </div>
          <ul class="pub-datos">
            <li><strong>Dirección</strong> Av. de las Palmas 123, Colonia Centro, Aguascalientes, México, 20000</li>
            <li><strong>Teléfono</strong> (449) 123 4567</li>
            <li><strong>WhatsApp</strong> +52 449 765 4321</li>
            <li><strong>Correo</strong> reservas@laspalmas.com</li>
            <li><strong>Recepción</strong> Abierta las 24 horas</li>
            <li><strong>Check-in / Check-out</strong> 15:00 hrs / 12:00 hrs</li>
            <li><strong>Restaurante La Palapa</strong> Todos los días de 7:00 a 22:00</li>
          </ul>
          <div style="margin-top:22px">
            <span class="pub-nota">Aeropuerto a 25 min · Central de autobuses a 10 min</span>
          </div>
        </div>
        <div>
          <figure style="margin:0;background:#fff;border:1px solid var(--arena-3);border-radius:16px;overflow:hidden">
            <img src="https://images.pexels.com/photos/1004409/pexels-photo-1004409.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Fachada del Hotel Las Palmas" loading="lazy" style="width:100%;display:block" />
            <figcaption style="padding:12px;text-align:center;color:var(--tinta-suave);font-size:.9rem">
              Centro de Aguascalientes
            </figcaption>
          </figure>
        </div>
      </div>
    </section>
  </main>

  <FooterHotel />
</div>
</template>
