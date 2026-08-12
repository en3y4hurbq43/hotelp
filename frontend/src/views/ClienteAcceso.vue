<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import FooterHotel from '../components/FooterHotel.vue'
import { useAuth } from '../stores/auth'
import { mensajeError } from '../api/http'

const router = useRouter()
const route = useRoute()
const auth = useAuth()

const modo = ref(route.query.nuevo ? 'registro' : 'login')   // 'login' | 'registro'
const cargando = ref(false)
const error = ref('')

const nombre = ref('')
const email = ref('')
const password = ref('')
const password2 = ref('')

async function enviar() {
  error.value = ''
  cargando.value = true
  try {
    if (modo.value === 'login') {
      await auth.login(email.value, password.value)
      if (auth.esEmpleado) return router.push('/panel')   // por si un empleado usa esta pantalla
    } else {
      await auth.registro({
        name: nombre.value,
        email: email.value,
        password: password.value,
        password_confirmation: password2.value
      })
    }
    router.push('/cuenta')
  } catch (e) {
    if (e.response?.status === 429) error.value = 'Demasiados intentos. Espera un minuto.'
    else error.value = mensajeError(e)
  } finally {
    cargando.value = false
  }
}
</script>

<template>
<div class="pub">
  <NavPublica />
  <main class="pub-contenido">
    <section class="pub-seccion" style="max-width:460px">
      <div class="cta-caja">
        <h1 class="cta-titulo">Mi cuenta</h1>
        <p class="cta-sub">Reserva más rápido y consulta tus estancias.</p>

        <div class="cta-tabs">
          <button :class="{ act: modo === 'login' }" @click="modo = 'login'; error = ''">Iniciar sesión</button>
          <button :class="{ act: modo === 'registro' }" @click="modo = 'registro'; error = ''">Crear cuenta</button>
        </div>

        <div v-if="error" class="aviso error" style="margin-bottom:14px">{{ error }}</div>

        <div v-if="modo === 'registro'" class="campo">
          <label>Nombre completo</label>
          <input v-model="nombre" placeholder="Tu nombre" />
        </div>
        <div class="campo">
          <label>Correo electrónico</label>
          <input v-model="email" type="email" placeholder="tucorreo@ejemplo.com" @keyup.enter="enviar" />
        </div>
        <div class="campo">
          <label>Contraseña</label>
          <input v-model="password" type="password" placeholder="••••••••" @keyup.enter="enviar" />
        </div>
        <div v-if="modo === 'registro'" class="campo">
          <label>Repite la contraseña</label>
          <input v-model="password2" type="password" placeholder="••••••••" @keyup.enter="enviar" />
        </div>

        <button class="pub-btn-amb" style="width:100%;margin-top:8px" :disabled="cargando" @click="enviar">
          {{ cargando ? 'Un momento…' : (modo === 'login' ? 'Entrar' : 'Crear mi cuenta') }}
        </button>

        <p v-if="modo === 'registro'" class="cta-nota">
          La contraseña debe tener al menos 8 caracteres, con letras y números.
        </p>
      </div>
    </section>
  </main>
  <FooterHotel />
</div>
</template>

<style scoped>
.cta-caja { background: #fff; border: 1px solid var(--arena-3); border-radius: 16px; padding: 32px; }
.cta-titulo { font-family: Fraunces, serif; color: var(--palma); font-size: 1.8rem; text-align: center; margin: 0 0 4px; }
.cta-sub { text-align: center; color: var(--tinta-suave); font-size: .9rem; margin: 0 0 22px; }
.cta-tabs { display: flex; gap: 6px; background: var(--arena); border-radius: 10px; padding: 4px; margin-bottom: 20px; }
.cta-tabs button { flex: 1; padding: 9px; border: none; background: none; border-radius: 8px; cursor: pointer; font: inherit; font-size: .9rem; color: var(--tinta-suave); }
.cta-tabs button.act { background: #fff; color: var(--palma); font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
.cta-nota { font-size: .78rem; color: var(--tinta-suave); text-align: center; margin: 14px 0 0; }
</style>
