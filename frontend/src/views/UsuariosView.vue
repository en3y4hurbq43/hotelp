<script setup>
import { ref, onMounted } from 'vue'
import http, { mensajeError } from '../api/http'

const lista = ref([])
const cargando = ref(true)
const error = ref('')
const exito = ref('')
const modal = ref(false)
const editando = ref(null)
const form = ref({ name: '', email: '', password: '', password_confirmation: '', rol: 'recepcionista' })

async function cargar() {
  cargando.value = true
  try { lista.value = (await http.get('/usuarios')).data }
  catch (e) { error.value = mensajeError(e) }
  finally { cargando.value = false }
}

function abrir(u = null) {
  editando.value = u
  form.value = u ? { name: u.name, email: u.email, password: '', password_confirmation: '', rol: u.rol }
                 : { name: '', email: '', password: '', password_confirmation: '', rol: 'recepcionista' }
  error.value = ''
  modal.value = true
}

function validar() {
  const f = form.value
  if (!f.name || f.name.trim().length < 3) return 'El nombre debe tener al menos 3 caracteres.'
  if (!/^\S+@\S+\.\S+$/.test(f.email)) return 'Escribe un correo válido.'
  if (!editando.value || f.password) {
    if (f.password.length < 8) return 'La contraseña debe tener al menos 8 caracteres.'
    if (!/[a-zA-Z]/.test(f.password) || !/\d/.test(f.password)) return 'La contraseña debe combinar letras y números.'
    if (f.password !== f.password_confirmation) return 'Las contraseñas no coinciden.'
  }
  return ''
}

async function guardar() {
  error.value = validar()
  if (error.value) return
  try {
    if (editando.value) { await http.put(`/usuarios/${editando.value.id}`, form.value); exito.value = 'Usuario actualizado.' }
    else { await http.post('/usuarios', form.value); exito.value = 'Usuario creado.' }
    modal.value = false; await cargar(); setTimeout(() => (exito.value = ''), 3000)
  } catch (e) { error.value = mensajeError(e) }
}

async function eliminar(u) {
  if (!confirm(`¿Eliminar la cuenta de ${u.name}?`)) return
  try { await http.delete(`/usuarios/${u.id}`); await cargar() }
  catch (e) { error.value = mensajeError(e) }
}

onMounted(cargar)
</script>

<template>
  <div class="acciones-top">
    <button class="btn" @click="abrir()">+ Crear usuario</button>
  </div>

  <div v-if="exito" class="aviso ok">{{ exito }}</div>
  <div v-if="error && !modal" class="aviso error">{{ error }}</div>

  <div class="tarjeta">
    <div v-if="cargando" class="vacio">Cargando…</div>
    <table v-else>
      <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr v-for="u in lista" :key="u.id">
          <td data-col="Nombre">{{ u.name }}</td>
          <td data-col="Correo">{{ u.email }}</td>
          <td data-col="Rol"><span class="pastilla" :class="u.rol">{{ u.rol }}</span></td>
          <td data-col="Acciones">
            <button class="enlace-accion" @click="abrir(u)">Editar</button>
            <button class="enlace-accion" @click="eliminar(u)">Eliminar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <div v-if="modal" class="fondo-modal" @click.self="modal = false">
    <div class="modal">
      <h2>{{ editando ? 'Editar usuario' : 'Crear usuario' }}</h2>
      <div v-if="error" class="aviso error">{{ error }}</div>
      <div class="campo"><label>Nombre</label><input v-model="form.name" placeholder="Carlos Rivas" /></div>
      <div class="campo"><label>Correo</label><input v-model="form.email" type="email" placeholder="carlos@laspalmas.com" /></div>
      <div class="campo"><label>Rol</label>
        <select v-model="form.rol"><option value="recepcionista">Recepcionista</option><option value="gerente">Gerente</option></select>
      </div>
      <div class="fila">
        <div class="campo"><label>Contraseña</label>
          <input v-model="form.password" type="password" :placeholder="editando ? 'Dejar vacío para no cambiar' : 'Mínimo 8'" /></div>
        <div class="campo"><label>Repetir contraseña</label><input v-model="form.password_confirmation" type="password" /></div>
      </div>
      <div class="acciones-modal">
        <button class="btn-linea" @click="modal = false">Cancelar</button>
        <button class="btn" @click="guardar">Guardar</button>
      </div>
    </div>
  </div>
</template>
