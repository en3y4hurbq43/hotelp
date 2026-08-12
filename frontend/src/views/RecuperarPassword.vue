<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { postRecuperar } from '../api/publico'

const router = useRouter()
const email = ref('')
const cargando = ref(false)
const resultado = ref(null)   // { tipo, message }
const error = ref('')

async function enviar() {
  error.value = ''; resultado.value = null
  if (!email.value) { error.value = 'Escribe tu correo.'; return }
  cargando.value = true
  try {
    resultado.value = await postRecuperar(email.value)
  } catch (e) {
    error.value = e?.data?.message || 'No se pudo procesar la solicitud.'
  } finally {
    cargando.value = false
  }
}
</script>

<template>
  <div class="pantalla-login">
    <div class="caja-login">
      <div class="marca-login">Hotel Las Palmas</div>
      <h2>Recuperar contraseña</h2>

      <div v-if="error" class="aviso error">{{ error }}</div>

      <!-- Respuesta del servidor -->
      <template v-if="resultado">
        <div class="aviso" :class="resultado.tipo === 'cliente' ? 'ok' : 'info'">
          {{ resultado.message }}
        </div>
        <button class="btn" style="width:100%" @click="router.push('/login')">Volver al inicio de sesión</button>
      </template>

      <!-- Formulario -->
      <template v-else>
        <p style="color:var(--tinta-suave);font-size:.88rem;margin:0 0 16px">
          Escribe tu correo y te enviaremos instrucciones para restablecer tu contraseña.
        </p>
        <div class="campo">
          <label for="correo">Correo electrónico</label>
          <input id="correo" v-model="email" type="email" placeholder="tucorreo@ejemplo.com" @keyup.enter="enviar" />
        </div>
        <button class="btn" style="width:100%" :disabled="cargando" @click="enviar">
          {{ cargando ? 'Enviando…' : 'Enviar instrucciones' }}
        </button>
        <div class="login-pie">
          <RouterLink to="/login" style="color:var(--ambar);text-decoration:none">← Volver al inicio de sesión</RouterLink>
        </div>
      </template>
    </div>
  </div>
</template>
