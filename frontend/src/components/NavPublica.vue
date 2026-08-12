<script setup>
import { useRouter } from 'vue-router'
import { useAuth } from '../stores/auth'
const router = useRouter()
const auth = useAuth()
</script>

<template>
  <header class="pub-nav">
    <RouterLink to="/" class="pub-marca">Hotel&nbsp;Las&nbsp;Palmas</RouterLink>
    <nav class="pub-links">
      <RouterLink to="/habitaciones">Habitaciones</RouterLink>
      <RouterLink to="/promociones">Promociones</RouterLink>
      <RouterLink to="/servicios">Servicios</RouterLink>
      <RouterLink to="/eventos">Eventos</RouterLink>
      <RouterLink to="/galeria">Galería</RouterLink>
      <RouterLink to="/contacto">Contacto</RouterLink>
    </nav>
    <!-- Personal con sesión -->
    <button v-if="auth.esEmpleado" class="pub-btn" @click="router.push('/panel')">Ir al panel</button>
    <!-- Cliente con sesión -->
    <button v-else-if="auth.esCliente" class="pub-btn destacado" @click="router.push('/cuenta')">Mi cuenta</button>
    <!-- Visitante sin sesión: un solo botón de acceso para todos -->
    <button v-else class="pub-btn destacado" @click="router.push('/login')">Iniciar sesión</button>
  </header>
</template>
