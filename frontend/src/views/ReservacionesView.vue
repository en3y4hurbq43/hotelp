<script setup>
import { ref, onMounted } from 'vue'
import http, { mensajeError } from '../api/http'

const lista = ref([])
const huespedes = ref([])
const disponibles = ref([])
const cargando = ref(true)
const error = ref('')
const exito = ref('')
const filtro = ref({ desde: '', hasta: '', estado: '', buscar: '' })

// El formulario vive en el panel derecho, no en un modal.
const editando = ref(null)
const form = ref({ id_huesped: '', id_habitacion: '', fecha_entrada: '', fecha_salida: '', notas: '' })

async function cargar() {
  cargando.value = true
  try {
    const { data } = await http.get('/reservaciones', { params: filtro.value })
    lista.value = filtro.value.buscar
      ? data.filter(r => r.huesped?.nombre?.toLowerCase().includes(filtro.value.buscar.toLowerCase()))
      : data
  } catch (e) { error.value = mensajeError(e) }
  finally { cargando.value = false }
}

async function cargarHuespedes() {
  if (!huespedes.value.length) huespedes.value = (await http.get('/huespedes')).data
}

async function buscarDisponibles() {
  disponibles.value = []
  form.value.id_habitacion = ''
  const { fecha_entrada, fecha_salida } = form.value
  if (!fecha_entrada || !fecha_salida) return
  if (fecha_salida <= fecha_entrada) { error.value = 'La salida debe ser posterior a la entrada.'; return }
  error.value = ''
  try {
    const { data } = await http.get('/habitaciones/disponibles', {
      params: { entrada: fecha_entrada, salida: fecha_salida }
    })
    disponibles.value = data
    if (editando.value?.habitacion && !data.some(h => h.id_habitacion === editando.value.id_habitacion)) {
      disponibles.value = [editando.value.habitacion, ...data]
    }
    if (editando.value) form.value.id_habitacion = editando.value.id_habitacion
  } catch (e) { error.value = mensajeError(e) }
}

function nueva() {
  editando.value = null
  form.value = { id_huesped: '', id_habitacion: '', fecha_entrada: '', fecha_salida: '', notas: '' }
  disponibles.value = []
  error.value = ''
  cargarHuespedes()
}

async function editar(r) {
  editando.value = r
  form.value = { id_huesped: r.id_huesped, id_habitacion: r.id_habitacion,
                 fecha_entrada: r.fecha_entrada, fecha_salida: r.fecha_salida, notas: r.notas || '' }
  error.value = ''
  await cargarHuespedes()
  await buscarDisponibles()
}

async function guardar() {
  error.value = ''
  const f = form.value
  if (!f.id_huesped) { error.value = 'Selecciona un huésped.'; return }
  if (!f.fecha_entrada || !f.fecha_salida) { error.value = 'Indica las fechas.'; return }
  if (!f.id_habitacion) { error.value = 'Selecciona una habitación disponible.'; return }
  try {
    if (editando.value) {
      await http.put(`/reservaciones/${editando.value.id_reservacion}`, f)
      exito.value = 'Reservación actualizada.'
    } else {
      await http.post('/reservaciones', f)
      exito.value = 'Reservación creada.'
    }
    nueva()
    await cargar()
    setTimeout(() => (exito.value = ''), 3000)
  } catch (e) { error.value = mensajeError(e) }
}

async function accion(r, ruta, confirmacion) {
  if (confirmacion && !confirm(confirmacion)) return
  try { await http.patch(`/reservaciones/${r.id_reservacion}/${ruta}`); await cargar() }
  catch (e) { error.value = mensajeError(e) }
}

const fecha = (f) => new Date(f + 'T00:00:00').toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric' })

onMounted(() => { cargar(); cargarHuespedes() })
</script>

<template>
  <div class="acciones-top">
    <button class="btn" @click="nueva">+ Nueva reservación</button>
  </div>

  <div v-if="exito" class="aviso ok">{{ exito }}</div>
  <div v-if="error && !editando" class="aviso error">{{ error }}</div>

  <!-- Filtros -->
  <div class="tarjeta" style="margin-bottom:16px">
    <div class="barra-filtros">
      <div><label>Desde</label><input v-model="filtro.desde" type="date" /></div>
      <div><label>Hasta</label><input v-model="filtro.hasta" type="date" /></div>
      <div>
        <label>Estado</label>
        <select v-model="filtro.estado">
          <option value="">Todos</option>
          <option value="reservada">Reservada</option>
          <option value="ocupada">Ocupada</option>
          <option value="finalizada">Finalizada</option>
          <option value="cancelada">Cancelada</option>
        </select>
      </div>
      <div style="flex:1"><label>Buscar huésped</label><input v-model="filtro.buscar" placeholder="Nombre o teléfono" /></div>
      <div><button class="btn-linea" @click="cargar">Filtrar</button></div>
    </div>
  </div>

  <!-- Tabla + panel de formulario -->
  <div class="split">
    <div class="tarjeta">
      <div v-if="cargando" class="vacio">Cargando…</div>
      <div v-else-if="!lista.length" class="vacio">No hay reservaciones con esos filtros.</div>
      <table v-else>
        <thead>
          <tr><th>Huésped</th><th>Habitación</th><th>Entrada</th><th>Salida</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
          <tr v-for="r in lista" :key="r.id_reservacion">
            <td data-col="Huésped">{{ r.huesped?.nombre }}</td>
            <td data-col="Habitación">{{ r.habitacion?.numero }} · {{ r.habitacion?.tipo }}</td>
            <td data-col="Entrada">{{ fecha(r.fecha_entrada) }}</td>
            <td data-col="Salida">{{ fecha(r.fecha_salida) }}</td>
            <td data-col="Estado"><span class="pastilla" :class="r.estado">{{ r.estado }}</span></td>
            <td data-col="Acciones">
              <button v-if="['reservada','ocupada'].includes(r.estado)" class="enlace-accion" @click="editar(r)">Editar</button>
              <button v-if="r.estado === 'reservada'" class="enlace-accion" @click="accion(r,'checkin')">Check-in</button>
              <button v-if="r.estado === 'ocupada'" class="enlace-accion" @click="accion(r,'checkout')">Check-out</button>
              <button v-if="r.estado === 'reservada'" class="enlace-accion" @click="accion(r,'cancelar','¿Cancelar esta reservación?')">Cancelar</button>
              <span v-if="r.estado === 'finalizada'" style="color:var(--tinta-suave);font-size:.82rem">Finalizada</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Panel: nueva / editar reservación -->
    <div class="tarjeta panel-form">
      <div class="titulo-seccion">{{ editando ? 'Editar reservación' : 'Nueva / editar reservación' }}</div>
      <div v-if="error && editando" class="aviso error">{{ error }}</div>

      <div class="campo">
        <label>Huésped</label>
        <select v-model="form.id_huesped">
          <option value="">Buscar o registrar huésped…</option>
          <option v-for="h in huespedes" :key="h.id_huesped" :value="h.id_huesped">{{ h.nombre }}</option>
        </select>
      </div>

      <div class="campo">
        <label>Fecha de entrada</label>
        <input v-model="form.fecha_entrada" type="date" @change="buscarDisponibles" />
      </div>
      <div class="campo">
        <label>Fecha de salida</label>
        <input v-model="form.fecha_salida" type="date" @change="buscarDisponibles" />
      </div>

      <div class="campo">
        <label>Habitación</label>
        <select v-model="form.id_habitacion" :disabled="!disponibles.length">
          <option value="">{{ disponibles.length ? 'Seleccionar habitación disponible' : 'Elige primero las fechas' }}</option>
          <option v-for="h in disponibles" :key="h.id_habitacion" :value="h.id_habitacion">
            {{ h.numero }} · {{ h.tipo }} · ${{ h.precio }}
          </option>
        </select>
      </div>

      <div class="campo">
        <label>Notas</label>
        <textarea v-model="form.notas" rows="2" placeholder="Observaciones (opcional)"></textarea>
      </div>

      <button class="btn" style="width:100%" @click="guardar">Guardar reservación</button>
    </div>
  </div>
</template>
