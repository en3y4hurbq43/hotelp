<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { postRestablecer } from '../api/publico'

const route = useRoute()
const router = useRouter()

const email = ref(route.query.email || '')
const token = ref(route.query.token || '')
const password = ref('')
const password2 = ref('')
const cargando = ref(false)
const error = ref('')
const listo = ref(false)

async function guardar() {
  error.value = ''
  if (password.value.length < 8) { error.value = 'La contraseña debe tener al menos 8 caracteres.'; return }
  if (password.value !== password2.value) { error.value = 'Las contraseñas no coinciden.'; return }
  cargando.value = true
  try {
    await postRestablecer({
      email: email.value,
      token: token.value,
      password: password.value,
      password_confirmation: password2.value
    })
    listo.value = true
  } catch (e) {
    error.value = e?.data?.errors ? Object.values(e.data.errors).flat().join(' ') : (e?.data?.message || 'No se pudo restablecer.')
  } finally {
    cargando.value = false
  }
}
</script>

<template>
  <div class="pantalla-login">
    <div class="caja-login">
      <div class="marca-login">Hotel Las Palmas</div>
      <h2>Nueva contraseña</h2>

      <div v-if="error" class="aviso error">{{ error }}</div>

      <template v-if="listo">
        <div class="aviso ok">Tu contraseña se actualizó. Ya puedes iniciar sesión.</div>
        <button class="btn" style="width:100%" @click="router.push('/login')">Iniciar sesión</button>
      </template>

      <template v-else>
        <div class="campo">
          <label>Nueva contraseña</label>
          <input v-model="password" type="password" placeholder="••••••••" />
        </div>
        <div class="campo">
          <label>Repite la contraseña</label>
          <input v-model="password2" type="password" placeholder="••••••••" @keyup.enter="guardar" />
        </div>
        <button class="btn" style="width:100%" :disabled="cargando" @click="guardar">
          {{ cargando ? 'Guardando…' : 'Guardar contraseña' }}
        </button>
        <p style="color:var(--tinta-suave);font-size:.78rem;text-align:center;margin-top:14px">
          Al menos 8 caracteres, con letras y números.
        </p>
      </template>
    </div>
  </div>
</template>
