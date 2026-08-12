<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuth } from '../stores/auth'
import { mensajeError } from '../api/http'

const email = ref('')
const password = ref('')
const recordarme = ref(false)
const error = ref('')
const cargando = ref(false)

const auth = useAuth()
const router = useRouter()
const route = useRoute()

const aviso = ref(route.query.expirada ? 'Tu sesión se cerró por inactividad. Vuelve a iniciar sesión.' : '')

async function entrar() {
  error.value = ''
  if (!email.value || !password.value) {
    error.value = 'Escribe tu correo y tu contraseña.'
    return
  }
  cargando.value = true
  try {
    await auth.login(email.value, password.value)
    // Redirige según el rol: personal al panel, cliente a su cuenta.
    if (auth.esCliente) router.push({ name: 'cliente-cuenta' })
    else router.push({ name: 'dashboard' })
  } catch (e) {
    if (e.response?.status === 429) {
      error.value = 'Demasiados intentos. Espera un minuto e inténtalo de nuevo.'
    } else {
      error.value = mensajeError(e)
    }
  } finally {
    cargando.value = false
  }
}
</script>

<template>
  <div class="pantalla-login">
    <div class="caja-login">
      <div class="marca-login">Hotel Las Palmas</div>
      <h2>Iniciar sesión</h2>

      <div v-if="aviso" class="aviso info">{{ aviso }}</div>
      <div v-if="error" class="aviso error">{{ error }}</div>

      <div class="campo">
        <label for="correo">Usuario / correo</label>
        <input id="correo" v-model="email" type="email" autocomplete="username"
               placeholder="usuario@hotel.com" @keyup.enter="entrar" />
      </div>

      <div class="campo">
        <label for="clave">Contraseña</label>
        <input id="clave" v-model="password" type="password" autocomplete="current-password"
               placeholder="••••••••" @keyup.enter="entrar" />
      </div>

      <div class="login-extra">
        <label><input type="checkbox" v-model="recordarme" /> Recordarme</label>
        <RouterLink to="/recuperar">¿Olvidaste tu contraseña?</RouterLink>
      </div>

      <button class="btn" style="width:100%" :disabled="cargando" @click="entrar">
        {{ cargando ? 'Entrando…' : 'Iniciar sesión' }}
      </button>

      <div class="login-crear">
        ¿Eres cliente nuevo?
        <RouterLink to="/cuenta/acceso?nuevo=1">Crea tu cuenta</RouterLink>
      </div>

      <div class="login-pie">
        <RouterLink to="/" style="color:var(--ambar);text-decoration:none">← Volver al inicio</RouterLink>
      </div>
    </div>
  </div>
</template>
