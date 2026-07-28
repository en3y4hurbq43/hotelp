<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuth } from './stores/auth'
import FooterHotel from './components/FooterHotel.vue'

const auth = useAuth()
const route = useRoute()
const router = useRouter()
const menuAbierto = ref(false)

const enPanel = computed(() => auth.autenticado && route.meta.requiereAuth)

const iniciales = () => (auth.user?.name || 'US')
  .split(' ').map(p => p[0]).slice(0, 2).join('').toUpperCase()

async function cerrarSesion() {
  await auth.logout()
  router.push({ name: 'inicio' })
}
</script>

<template>
  <RouterView v-if="!enPanel" />

  <div v-else class="app-panel">
    <!-- Barra de navegación: Inicio + todas las páginas -->
    <header class="barra">
      <span class="marca">Hotel Las Palmas</span>
      <nav class="barra-menu">
        <RouterLink to="/">Inicio</RouterLink>
        <RouterLink to="/panel">Dashboard</RouterLink>
        <RouterLink to="/panel/reservaciones">Reservaciones</RouterLink>
        <RouterLink to="/panel/huespedes">Huéspedes</RouterLink>
        <RouterLink to="/panel/habitaciones">Habitaciones</RouterLink>
        <RouterLink to="/panel/pagos">Pagos</RouterLink>
        <RouterLink v-if="auth.esGerente" to="/panel/reportes">Reportes</RouterLink>
        <RouterLink v-if="auth.esGerente" to="/panel/usuarios">Usuarios</RouterLink>
      </nav>
      <div class="avatar" @click="menuAbierto = !menuAbierto">
        {{ iniciales() }}
        <div v-if="menuAbierto" class="menu-usuario" @click.stop>
          <div class="info">
            <div class="n">{{ auth.user?.name }}</div>
            <div class="r">{{ auth.user?.rol }}</div>
          </div>
          <button @click="cerrarSesion">Cerrar sesión</button>
        </div>
      </div>
    </header>

    <!-- Franja hero (título de la sección) -->
    <section class="hero-franja">
      <svg class="hero-franja-palma" viewBox="0 0 200 260" aria-hidden="true">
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
      <div class="hero-franja-texto">
        <h1>{{ route.meta.titulo }}</h1>
        <p v-if="route.meta.subtitulo">{{ route.meta.subtitulo }}</p>
      </div>
    </section>

    <main class="contenido" @click="menuAbierto = false">
      <RouterView />
    </main>

    <!-- Mismo footer que la portada -->
    <FooterHotel />
  </div>
</template>
