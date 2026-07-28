<script setup>
import { ref, onMounted } from 'vue'
import http, { mensajeError } from '../api/http'
import { useAuth } from '../stores/auth'

const auth = useAuth()
const lista = ref([])
const cargando = ref(true)
const error = ref('')
const exito = ref('')
const modal = ref(false)
const editando = ref(null)
const form = ref({ numero: '', tipo: 'sencilla', precio: '', estado: 'disponible' })

async function cargar() {
  cargando.value = true
  try { lista.value = (await http.get('/habitaciones')).data }
  catch (e) { error.value = mensajeError(e) }
  finally { cargando.value = false }
}

function abrir(h = null) {
  editando.value = h
  form.value = h ? { numero: h.numero, tipo: h.tipo, precio: h.precio, estado: h.estado }
                 : { numero: '', tipo: 'sencilla', precio: '', estado: 'disponible' }
  error.value = ''
  modal.value = true
}

async function guardar() {
  error.value = ''
  if (!form.value.numero?.trim()) { error.value = 'El número es obligatorio.'; return }
  if (!(Number(form.value.precio) > 0)) { error.value = 'El precio debe ser mayor a cero.'; return }
  try {
    if (editando.value) { await http.put(`/habitaciones/${editando.value.id_habitacion}`, form.value); exito.value = 'Habitación actualizada.' }
    else { await http.post('/habitaciones', form.value); exito.value = 'Habitación registrada.' }
    modal.value = false; await cargar(); setTimeout(() => (exito.value = ''), 3000)
  } catch (e) { error.value = mensajeError(e) }
}

async function eliminar(h) {
  if (!confirm(`¿Eliminar la habitación ${h.numero}?`)) return
  try { await http.delete(`/habitaciones/${h.id_habitacion}`); await cargar() }
  catch (e) { error.value = mensajeError(e) }
}

const pesos = (n) => Number(n).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })
onMounted(cargar)
</script>

<template>
  <div class="acciones-top">
    <button v-if="auth.esGerente" class="btn" @click="abrir()">+ Agregar habitación</button>
  </div>

  <div v-if="exito" class="aviso ok">{{ exito }}</div>
  <div v-if="error && !modal" class="aviso error">{{ error }}</div>

  <div class="tarjeta">
    <div v-if="cargando" class="vacio">Cargando…</div>
    <div v-else-if="!lista.length" class="vacio">No hay habitaciones.</div>
    <table v-else>
      <thead><tr><th>Número</th><th>Tipo</th><th>Precio por noche</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr v-for="h in lista" :key="h.id_habitacion">
          <td data-col="Número">{{ h.numero }}</td>
          <td data-col="Tipo" style="text-transform:capitalize">{{ h.tipo }}</td>
          <td data-col="Precio">{{ pesos(h.precio) }}</td>
          <td data-col="Estado"><span class="pastilla" :class="h.estado">{{ h.estado }}</span></td>
          <td data-col="Acciones">
            <template v-if="auth.esGerente">
              <button class="enlace-accion" @click="abrir(h)">Editar</button>
              <button class="enlace-accion" @click="eliminar(h)">Eliminar</button>
            </template>
            <span v-else style="color:var(--tinta-suave);font-size:.82rem">Solo lectura</span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <div v-if="modal" class="fondo-modal" @click.self="modal = false">
    <div class="modal">
      <h2>{{ editando ? 'Editar habitación' : 'Agregar habitación' }}</h2>
      <div v-if="error" class="aviso error">{{ error }}</div>
      <div class="fila">
        <div class="campo"><label>Número</label><input v-model="form.numero" placeholder="101" /></div>
        <div class="campo"><label>Tipo</label>
          <select v-model="form.tipo"><option value="sencilla">Sencilla</option><option value="doble">Doble</option><option value="suite">Suite</option></select>
        </div>
      </div>
      <div class="fila">
        <div class="campo"><label>Precio por noche</label><input v-model="form.precio" type="number" min="1" placeholder="850" /></div>
        <div class="campo"><label>Estado</label>
          <select v-model="form.estado"><option value="disponible">Disponible</option><option value="ocupada">Ocupada</option><option value="mantenimiento">Mantenimiento</option></select>
        </div>
      </div>
      <div class="acciones-modal">
        <button class="btn-linea" @click="modal = false">Cancelar</button>
        <button class="btn" @click="guardar">Guardar</button>
      </div>
    </div>
  </div>
</template>
