<script setup>
import { ref, onMounted } from 'vue'
import http, { mensajeError } from '../api/http'

const lista = ref([])
const buscar = ref('')
const cargando = ref(true)
const error = ref('')
const exito = ref('')
const modal = ref(false)
const editando = ref(null)
const form = ref({ nombre: '', telefono: '', identificacion: '' })

async function cargar() {
  cargando.value = true
  try { lista.value = (await http.get('/huespedes', { params: { buscar: buscar.value } })).data }
  catch (e) { error.value = mensajeError(e) }
  finally { cargando.value = false }
}

function abrir(h = null) {
  editando.value = h
  form.value = h ? { nombre: h.nombre, telefono: h.telefono, identificacion: h.identificacion }
                 : { nombre: '', telefono: '', identificacion: '' }
  error.value = ''
  modal.value = true
}

async function guardar() {
  error.value = ''
  if (!form.value.nombre?.trim()) { error.value = 'El nombre es obligatorio.'; return }
  try {
    if (editando.value) { await http.put(`/huespedes/${editando.value.id_huesped}`, form.value); exito.value = 'Huésped actualizado.' }
    else { await http.post('/huespedes', form.value); exito.value = 'Huésped registrado.' }
    modal.value = false; await cargar(); setTimeout(() => (exito.value = ''), 3000)
  } catch (e) { error.value = mensajeError(e) }
}

async function eliminar(h) {
  if (!confirm(`¿Eliminar a ${h.nombre}?`)) return
  try { await http.delete(`/huespedes/${h.id_huesped}`); await cargar() }
  catch (e) { error.value = mensajeError(e) }
}

onMounted(cargar)
</script>

<template>
  <div class="acciones-top">
    <button class="btn" @click="abrir()">+ Registrar huésped</button>
  </div>

  <div v-if="exito" class="aviso ok">{{ exito }}</div>
  <div v-if="error && !modal" class="aviso error">{{ error }}</div>

  <div class="tarjeta">
    <div class="barra-filtros">
      <div style="flex:1"><input v-model="buscar" placeholder="Buscar por nombre o teléfono" @input="cargar" /></div>
    </div>
    <div v-if="cargando" class="vacio">Cargando…</div>
    <div v-else-if="!lista.length" class="vacio">Aún no hay huéspedes.</div>
    <table v-else>
      <thead><tr><th>Nombre</th><th>Teléfono</th><th>Identificación</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr v-for="h in lista" :key="h.id_huesped">
          <td data-col="Nombre">{{ h.nombre }}</td>
          <td data-col="Teléfono">{{ h.telefono || '—' }}</td>
          <td data-col="ID">{{ h.identificacion || '—' }}</td>
          <td data-col="Acciones">
            <button class="enlace-accion" @click="abrir(h)">Editar</button>
            <button class="enlace-accion" @click="eliminar(h)">Eliminar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <div v-if="modal" class="fondo-modal" @click.self="modal = false">
    <div class="modal">
      <h2>{{ editando ? 'Editar huésped' : 'Registrar huésped' }}</h2>
      <div v-if="error" class="aviso error">{{ error }}</div>
      <div class="campo"><label>Nombre completo</label><input v-model="form.nombre" placeholder="Ana Torres Gil" /></div>
      <div class="fila">
        <div class="campo"><label>Teléfono</label><input v-model="form.telefono" placeholder="5551234567" /></div>
        <div class="campo"><label>Identificación</label><input v-model="form.identificacion" placeholder="INE / pasaporte" /></div>
      </div>
      <div class="acciones-modal">
        <button class="btn-linea" @click="modal = false">Cancelar</button>
        <button class="btn" @click="guardar">Guardar</button>
      </div>
    </div>
  </div>
</template>
