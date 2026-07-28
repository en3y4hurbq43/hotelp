<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '../stores/auth'
import FooterHotel from '../components/FooterHotel.vue'

const router = useRouter()
const auth = useAuth()

const entrada = ref('')
const salida = ref('')

function consultar() {
  router.push('/contacto')
}

/* Habitaciones: estructura inspirada en sitios de hotel reales
   (tipo + para quién es + detalle), con las 3 categorías del sistema. */
const habitaciones = [
  { tipo: 'Sencilla', img: 'https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg?auto=compress&cs=tinysrgb&w=800', slug: 'sencilla-jardin', precio: 850, mts: '18 m²', personas: '1 persona',
    desc: 'La opción ideal para viajeros ejecutivos o estancias breves. Cama matrimonial, escritorio, WiFi de cortesía y ambiente libre de humo.' },
  { tipo: 'Doble', img: 'https://images.pexels.com/photos/1743229/pexels-photo-1743229.jpeg?auto=compress&cs=tinysrgb&w=800', slug: 'doble-familiar', precio: 1250, mts: '26 m²', personas: '2-4 personas',
    desc: 'Comodidad para compartir. Dos camas matrimoniales, aire acondicionado y vista al jardín de palmas. Perfecta para familia o amigos.' },
  { tipo: 'Suite', img: 'https://images.pexels.com/photos/271639/pexels-photo-271639.jpeg?auto=compress&cs=tinysrgb&w=800', slug: 'master-suite', precio: 2400, mts: '40 m²', personas: '2-3 personas',
    desc: 'Espaciosa y elegante: cama King Size, sala independiente y terraza privada. El equilibrio perfecto entre descanso y lujo.' }
]

const servicios = [
  'Alberca climatizada', 'Restaurante La Palapa', 'Room service 7:00–22:00', 'WiFi de cortesía',
  'Estacionamiento techado', 'Lavandería y tintorería', 'Consigna de equipaje', 'Recepción 24 horas'
]

const beneficios = [
  { t: 'Tarifa preferente', d: 'Precio especial en todas tus estancias al reservar directo con nosotros.' },
  { t: 'Early check-in / late check-out', d: 'Llega antes o quédate más tarde, sujeto a disponibilidad.' },
  { t: '10% en el restaurante', d: 'Descuento en alimentos y bebidas de La Palapa durante tu estancia.' }
]

const galeria = [
  { img: 'https://images.pexels.com/photos/1004409/pexels-photo-1004409.jpeg?auto=compress&cs=tinysrgb&w=600', alt: 'Fachada del hotel' },
  { img: 'https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=600', alt: 'Alberca con palmas' },
  { img: 'https://images.pexels.com/photos/271639/pexels-photo-271639.jpeg?auto=compress&cs=tinysrgb&w=800', slug: 'master-suite', alt: 'Suite con terraza' },
  { img: 'https://images.pexels.com/photos/262978/pexels-photo-262978.jpeg?auto=compress&cs=tinysrgb&w=600', alt: 'Restaurante La Palapa' },
  { img: 'https://images.pexels.com/photos/1743229/pexels-photo-1743229.jpeg?auto=compress&cs=tinysrgb&w=800', slug: 'doble-familiar', alt: 'Habitación doble' },
  { img: 'https://images.pexels.com/photos/2306281/pexels-photo-2306281.jpeg?auto=compress&cs=tinysrgb&w=600', alt: 'Salón de eventos' }
]

const pesos = (n) => n.toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 })
</script>

<template>
<div class="lp">

  <!-- Encabezado público -->
  <header class="lp-nav">
    <span class="lp-marca">Hotel&nbsp;Las&nbsp;Palmas</span>
    <nav class="lp-nav-links">
      <RouterLink to="/habitaciones">Habitaciones</RouterLink>
      <RouterLink to="/promociones">Promociones</RouterLink>
      <RouterLink to="/servicios">Servicios</RouterLink>
      <RouterLink to="/eventos">Eventos</RouterLink>
      <RouterLink to="/galeria">Galería</RouterLink>
      <RouterLink to="/contacto">Contacto</RouterLink>
    </nav>
    <button v-if="auth.autenticado" class="lp-btn-nav" @click="router.push('/panel')">Ir al panel</button>
    <button v-else class="lp-btn-nav" @click="router.push('/login')">Acceso empleados</button>
  </header>

  <!-- HERO -->
  <section class="lp-hero">
    <svg class="lp-palma lp-palma-izq" viewBox="0 0 200 260" aria-hidden="true">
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
    <svg class="lp-palma lp-palma-der" viewBox="0 0 200 260" aria-hidden="true">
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

    <div class="lp-hero-texto">
      <span class="lp-eyebrow">Aguascalientes · desde 2010</span>
      <h1>Descansa<br>entre palmas</h1>
      <p>Un hotel tranquilo en el corazón de la ciudad, donde cada estancia se siente como una pausa merecida.</p>
    </div>

    <div class="lp-disponibilidad">
      <div class="lp-campo">
        <label for="in">Llegada</label>
        <input id="in" v-model="entrada" type="date" />
      </div>
      <div class="lp-campo">
        <label for="out">Salida</label>
        <input id="out" v-model="salida" type="date" />
      </div>
      <button class="lp-btn-amb" @click="consultar">Consultar disponibilidad</button>
    </div>
  </section>

  <!-- SUITE DESTACADA -->
  <section class="lp-seccion">
    <div class="lp-destacado">
      <img src="https://images.pexels.com/photos/271639/pexels-photo-271639.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Suite Palma Real con sala y terraza" />
      <div class="lp-destacado-texto">
        <span class="lp-eyebrow oscuro">Nuestra joya</span>
        <h2>Suite Palma Real</h2>
        <p>La habitación más exclusiva del hotel: sala independiente, terraza privada con vista al jardín
           de palmas y una atmósfera que combina lo clásico con las comodidades de hoy.
           Una experiencia superior en pleno centro de Aguascalientes.</p>
        <button class="lp-btn-linea" @click="router.push('/habitaciones/master-suite')">Ver la suite</button>
      </div>
    </div>
  </section>

  <!-- HABITACIONES -->
  <section id="habitaciones" class="lp-seccion">
    <div class="lp-titulo">
      <span class="lp-eyebrow oscuro">Tu descanso, con estilo</span>
      <h2>Habitaciones para cada tipo de viaje</h2>
      <p class="lp-sub">Nuestras habitaciones combinan el encanto del centro con el confort y la privacidad
         que necesitas, ya sea en viaje de trabajo o de descanso.</p>
    </div>
    <div class="lp-habs">
      <article v-for="h in habitaciones" :key="h.tipo" class="lp-hab">
        <img class="lp-hab-img" :src="h.img" :alt="'Habitación ' + h.tipo" />
        <div class="lp-hab-cuerpo">
          <span class="lp-hab-tipo">{{ h.tipo }}</span>
          <p class="lp-hab-desc">{{ h.desc }}</p>
          <div class="lp-hab-meta">{{ h.mts }} · {{ h.personas }}</div>
          <div class="lp-hab-pie">
            <div><strong>{{ pesos(h.precio) }}</strong><span> / noche</span></div>
            <button class="lp-btn-linea" @click="router.push('/habitaciones/' + h.slug)">Ver detalle</button>
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- CLUB DE BENEFICIOS -->
  <section class="lp-seccion lp-club">
    <div class="lp-titulo">
      <span class="lp-eyebrow">Palmas Club</span>
      <h2>Beneficios solo para quienes reservan directo</h2>
    </div>
    <div class="lp-beneficios">
      <div v-for="b in beneficios" :key="b.t" class="lp-beneficio">
        <h3>{{ b.t }}</h3>
        <p>{{ b.d }}</p>
      </div>
    </div>
    <div style="text-align:center;margin-top:26px">
      <button class="lp-btn-amb" @click="consultar">Quiero unirme</button>
    </div>
  </section>

  <!-- SERVICIOS -->
  <section id="servicios" class="lp-seccion">
    <div class="lp-titulo">
      <span class="lp-eyebrow oscuro">Servicios</span>
      <h2>Mucho más que hospedaje</h2>
    </div>
    <div class="lp-servicios">
      <div v-for="s in servicios" :key="s" class="lp-serv">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M5 12l5 5L19 7"/></svg>
        <span>{{ s }}</span>
      </div>
    </div>
  </section>

  <!-- EVENTOS -->
  <section id="eventos" class="lp-seccion">
    <div class="lp-destacado lp-destacado-invertido">
      <img src="https://images.pexels.com/photos/2306281/pexels-photo-2306281.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Salón Las Palmas para eventos" />
      <div class="lp-destacado-texto">
        <span class="lp-eyebrow oscuro">Eventos</span>
        <h2>Espacios con alma</h2>
        <p>Celebra juntas de trabajo, XV años o bodas en el Salón Las Palmas: capacidad para 120
           personas, equipo audiovisual y un servicio que hace memorable cada ocasión.</p>
        <button class="lp-btn-linea" @click="consultar">Cotizar un evento</button>
      </div>
    </div>
  </section>

  <!-- GALERÍA -->
  <section id="galeria" class="lp-seccion">
    <div class="lp-titulo">
      <span class="lp-eyebrow oscuro">Galería</span>
      <h2>Un recorrido por el hotel</h2>
    </div>
    <div class="lp-galeria">
      <img v-for="g in galeria" :key="g.img" :src="g.img" :alt="g.alt" />
    </div>
  </section>

  <!-- VENTAJAS DE RESERVAR DIRECTO -->
  <section class="lp-seccion">
    <div class="lp-ventajas">
      <div class="lp-ventaja"><h3>Precio más bajo garantizado</h3><p>Reservar por teléfono o WhatsApp con recepción siempre tiene la mejor tarifa.</p></div>
      <div class="lp-ventaja"><h3>Early check-in</h3><p>Adelanta tu llegada, sujeto a disponibilidad.</p></div>
      <div class="lp-ventaja"><h3>Late check-out dominical</h3><p>Los domingos disfruta tu habitación hasta las 2:00 pm.</p></div>
    </div>
  </section>

  <!-- CONTACTO -->
  <section id="contacto" class="lp-seccion lp-contacto">
    <div class="lp-contacto-info">
      <span class="lp-eyebrow oscuro">Contacto</span>
      <h2>Donde empieza todo</h2>
      <p>Estamos en pleno centro, a pasos de los principales atractivos y con conexión fácil al
         aeropuerto y la central de autobuses. Nuestro equipo de recepción confirma tu reservación
         por teléfono o WhatsApp.</p>
      <ul class="lp-datos">
        <li><strong>Dirección</strong> Av. de las Palmas 123, Centro, Aguascalientes, 20000</li>
        <li><strong>Teléfono</strong> (449) 123 4567</li>
        <li><strong>WhatsApp</strong> +52 449 765 4321</li>
        <li><strong>Correo</strong> reservas@laspalmas.com</li>
        <li><strong>Recepción</strong> Abierta las 24 horas</li>
      </ul>
    </div>
    <div class="lp-mapa">
      <img src="https://images.pexels.com/photos/1004409/pexels-photo-1004409.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Fachada del Hotel Las Palmas" loading="lazy" />
      <span>Centro de Aguascalientes</span>
    </div>
  </section>

  <FooterHotel />
</div>
</template>

<style scoped>
.lp {
  --palma: #1c3d33; --palma-claro: #2f5c4d;
  --arena: #f6f0e4; --arena-2: #efe7d6;
  --ambar: #c8873c; --ambar-claro: #e0a95a;
  --tinta: #23201b; --tinta-suave: #6f6a5f;
  font-family: Inter, system-ui, sans-serif;
  color: var(--tinta); background: var(--arena); line-height: 1.6;
}
.lp h1, .lp h2, .lp h3 { font-family: Fraunces, Georgia, serif; font-weight: 600; line-height: 1.1; margin: 0; }
.lp * { box-sizing: border-box; }

.lp-eyebrow { font-size: .72rem; letter-spacing: .22em; text-transform: uppercase; color: var(--ambar-claro); font-weight: 600; }
.lp-eyebrow.oscuro { color: var(--ambar); }

/* Nav */
.lp-nav { position: absolute; top: 0; left: 0; right: 0; z-index: 5; display: flex; align-items: center; gap: 20px; padding: 20px 40px; }
.lp-marca { font-family: Fraunces, serif; font-weight: 600; color: #fff; font-size: 1.15rem; }
.lp-nav-links { display: flex; gap: 22px; margin-left: auto; }
.lp-nav-links a { color: #f6f0e4; text-decoration: none; font-size: .9rem; opacity: .85; }
.lp-nav-links a:hover { opacity: 1; }
.lp-btn-nav { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.3); padding: 9px 16px; border-radius: 30px; cursor: pointer; font: inherit; font-size: .85rem; backdrop-filter: blur(4px); }
.lp-btn-nav:hover { background: rgba(255,255,255,.2); }

/* Hero */
.lp-hero { position: relative; overflow: hidden; padding: 150px 40px 90px; text-align: center;
  background: linear-gradient(180deg, #16302a 0%, #1c3d33 45%, #4a5f43 78%, #c8873c 130%); color: #fff; }
.lp-hero-texto { position: relative; z-index: 3; max-width: 640px; margin: 0 auto; }
.lp-hero h1 { font-size: clamp(3rem, 8vw, 5.5rem); margin: 14px 0 18px; letter-spacing: -.02em; }
.lp-hero p { font-size: 1.1rem; color: #eadfce; max-width: 480px; margin: 0 auto; }
.lp-palma { position: absolute; bottom: -20px; width: 300px; height: auto; color: rgba(10,26,22,.55); z-index: 2; }
.lp-palma-izq { left: -60px; transform: rotate(-12deg); }
.lp-palma-der { right: -60px; transform: rotate(12deg) scaleX(-1); }

.lp-disponibilidad { position: relative; z-index: 4; display: flex; gap: 14px; align-items: flex-end;
  background: #fff; border-radius: 14px; padding: 18px; max-width: 620px; margin: 48px auto -80px;
  box-shadow: 0 20px 50px rgba(20,40,34,.28); }
.lp-campo { flex: 1; text-align: left; }
.lp-campo label { display: block; font-size: .72rem; letter-spacing: .1em; text-transform: uppercase; color: var(--tinta-suave); margin-bottom: 6px; }
.lp-campo input { width: 100%; padding: 11px 12px; border: 1px solid #e2dccc; border-radius: 8px; font: inherit; color: var(--tinta); background: #fff; }
.lp-campo input:focus { outline: 2px solid var(--ambar); outline-offset: -1px; border-color: transparent; }
.lp-btn-amb { background: var(--ambar); color: #fff; border: none; padding: 12px 22px; border-radius: 8px; cursor: pointer; font: inherit; font-weight: 600; white-space: nowrap; }
.lp-btn-amb:hover { background: #b5762f; }

/* Secciones */
.lp-seccion { max-width: 1080px; margin: 0 auto; padding: 110px 40px 20px; }
.lp-titulo { text-align: center; margin-bottom: 44px; }
.lp-titulo h2 { font-size: clamp(1.8rem, 4vw, 2.6rem); margin-top: 10px; }
.lp-sub { color: var(--tinta-suave); max-width: 560px; margin: 14px auto 0; }

/* Destacado (suite / eventos): imagen + texto lado a lado */
.lp-destacado { display: grid; grid-template-columns: 1.1fr 1fr; gap: 40px; align-items: center;
  background: #fff; border: 1px solid var(--arena-2); border-radius: 18px; overflow: hidden; }
.lp-destacado img { width: 100%; height: 100%; object-fit: cover; display: block; }
.lp-destacado-texto { padding: 36px 40px 36px 0; }
.lp-destacado-invertido { grid-template-columns: 1fr 1.1fr; }
.lp-destacado-invertido img { order: 2; }
.lp-destacado-invertido .lp-destacado-texto { order: 1; padding: 36px 0 36px 40px; }
.lp-destacado h2 { font-size: clamp(1.6rem, 3.5vw, 2.2rem); margin: 10px 0 14px; }
.lp-destacado p { color: var(--tinta-suave); margin: 0 0 22px; }

/* Habitaciones */
.lp-habs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
.lp-hab { background: #fff; border: 1px solid var(--arena-2); border-radius: 14px; overflow: hidden;
  display: flex; flex-direction: column; transition: transform .18s ease, box-shadow .18s ease; }
.lp-hab:hover { transform: translateY(-4px); box-shadow: 0 14px 34px rgba(28,61,51,.12); }
.lp-hab-img { width: 100%; aspect-ratio: 400/260; object-fit: cover; display: block; }
.lp-hab-cuerpo { padding: 20px 24px 24px; display: flex; flex-direction: column; flex: 1; }
.lp-hab-tipo { font-family: Fraunces, serif; font-size: 1.4rem; color: var(--palma); font-weight: 600; }
.lp-hab-desc { color: var(--tinta-suave); font-size: .9rem; flex: 1; margin: 8px 0 0; }
.lp-hab-meta { font-size: .78rem; color: var(--ambar); font-weight: 600; letter-spacing: .04em; margin: 14px 0; text-transform: uppercase; }
.lp-hab-pie { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--arena-2); padding-top: 16px; }
.lp-hab-pie strong { font-size: 1.25rem; color: var(--palma); }
.lp-hab-pie span { color: var(--tinta-suave); font-size: .85rem; }
.lp-btn-linea { background: none; border: 1px solid var(--palma); color: var(--palma); padding: 8px 16px; border-radius: 30px; cursor: pointer; font: inherit; font-size: .85rem; }
.lp-btn-linea:hover { background: var(--palma); color: #fff; }

/* Club de beneficios */
.lp-club { background: var(--palma); border-radius: 22px; color: #fff; }
.lp-club .lp-titulo h2 { color: #fff; }
.lp-beneficios { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
.lp-beneficio { padding: 24px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 12px; }
.lp-beneficio h3 { color: var(--ambar-claro); font-size: 1.05rem; margin-bottom: 8px; }
.lp-beneficio p { color: #dfe7de; font-size: .9rem; margin: 0; }

/* Servicios (lista con palomitas) */
.lp-servicios { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
.lp-serv { display: flex; align-items: center; gap: 10px; padding: 16px 18px; background: #fff;
  border: 1px solid var(--arena-2); border-radius: 10px; color: var(--ambar); }
.lp-serv span { color: var(--tinta); font-size: .9rem; }

/* Galería */
.lp-galeria { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
.lp-galeria img { width: 100%; aspect-ratio: 400/260; object-fit: cover; border-radius: 12px;
  border: 1px solid var(--arena-2); transition: transform .18s ease; }
.lp-galeria img:hover { transform: scale(1.02); }

/* Ventajas de reservar directo */
.lp-ventajas { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
.lp-ventaja { text-align: center; padding: 26px 22px; border: 1px dashed var(--ambar); border-radius: 14px; background: #fffdf8; }
.lp-ventaja h3 { color: var(--palma); font-size: 1.05rem; margin-bottom: 8px; }
.lp-ventaja p { color: var(--tinta-suave); font-size: .88rem; margin: 0; }

/* Contacto */
.lp-contacto { display: grid; grid-template-columns: 1.3fr 1fr; gap: 40px; align-items: center; padding-bottom: 90px; }
.lp-contacto h2 { font-size: clamp(1.8rem, 4vw, 2.4rem); margin: 10px 0 16px; }
.lp-contacto p { color: var(--tinta-suave); }
.lp-datos { list-style: none; padding: 0; margin: 22px 0 0; }
.lp-datos li { padding: 12px 0; border-bottom: 1px solid var(--arena-2); font-size: .92rem; }
.lp-datos strong { display: block; font-size: .72rem; letter-spacing: .12em; text-transform: uppercase; color: var(--ambar); margin-bottom: 3px; }
.lp-mapa { border-radius: 16px; overflow: hidden; border: 1px solid var(--arena-2); background: #fff; text-align: center; }
.lp-mapa img { width: 100%; display: block; }
.lp-mapa span { display: block; padding: 12px; font-size: .9rem; color: var(--tinta-suave); }

/* Responsivo */
@media (max-width: 820px) {
  .lp-habs, .lp-beneficios, .lp-ventajas { grid-template-columns: 1fr; }
  .lp-servicios, .lp-galeria { grid-template-columns: repeat(2, 1fr); }
  .lp-contacto, .lp-destacado, .lp-destacado-invertido { grid-template-columns: 1fr; }
  .lp-destacado-texto, .lp-destacado-invertido .lp-destacado-texto { padding: 26px; order: 2; }
  .lp-destacado img, .lp-destacado-invertido img { order: 1; }
  .lp-palma { width: 200px; opacity: .6; }
}
@media (max-width: 560px) {
  .lp-nav { padding: 16px 20px; flex-wrap: wrap; }
  .lp-nav-links { display: none; }
  .lp-hero { padding: 120px 20px 80px; }
  .lp-disponibilidad { flex-direction: column; align-items: stretch; margin-bottom: -100px; }
  .lp-seccion { padding: 100px 20px 20px; }
  .lp-servicios, .lp-galeria { grid-template-columns: 1fr; }
}
@media (prefers-reduced-motion: reduce) { .lp-hab, .lp-galeria img { transition: none; } }
</style>
