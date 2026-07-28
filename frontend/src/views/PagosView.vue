<script setup>
import { ref, computed, onMounted } from 'vue'
import http, { mensajeError } from '../api/http'

const reservaciones = ref([])
const cargando = ref(true)
const error = ref('')
const exito = ref('')

const seleccion = ref(null)   // reservación elegida
const recibo = ref(null)
const form = ref({ monto: '', fecha: new Date().toISOString().slice(0, 10) })

// Solo tiene sentido pagar reservaciones activas o en curso.
const cobrables = computed(() =>
  reservaciones.value.filter(r => ['reservada', 'ocupada', 'finalizada'].includes(r.estado)))

async function cargar() {
  cargando.value = true
  try { reservaciones.value = (await http.get('/reservaciones')).data }
  catch (e) { error.value = mensajeError(e) }
  finally { cargando.value = false }
}

async function elegir(r) {
  seleccion.value = r
  error.value = ''; exito.value = ''
  form.value = { monto: '', fecha: new Date().toISOString().slice(0, 10) }
  await verRecibo(r)
}

async function verRecibo(r) {
  try { recibo.value = (await http.get(`/reservaciones/${r.id_reservacion}/recibo`)).data }
  catch (e) { error.value = mensajeError(e) }
}

async function registrarPago() {
  error.value = ''
  if (!(Number(form.value.monto) > 0)) { error.value = 'El monto debe ser mayor a cero.'; return }
  try {
    await http.post('/pagos', {
      id_reservacion: seleccion.value.id_reservacion,
      monto: form.value.monto,
      fecha: form.value.fecha
    })
    exito.value = 'Pago registrado.'
    form.value.monto = ''
    await verRecibo(seleccion.value)
    setTimeout(() => (exito.value = ''), 3000)
  } catch (e) { error.value = mensajeError(e) }
}

const pesos = (n) => Number(n).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })
const fecha = (f) => new Date(f + 'T00:00:00').toLocaleDateString('es-MX')

onMounted(cargar)
</script>

<template>
  <div v-if="exito" class="aviso ok">{{ exito }}</div>
  <div v-if="error" class="aviso error">{{ error }}</div>

  <div class="split">
    <!-- Lista de reservaciones cobrables -->
    <div class="tarjeta">
      <div class="titulo-seccion">Reservaciones</div>
      <div v-if="cargando" class="vacio">Cargando…</div>
      <div v-else-if="!cobrables.length" class="vacio">No hay reservaciones para cobrar.</div>
      <table v-else>
        <thead><tr><th>Huésped</th><th>Habitación</th><th>Estado</th><th></th></tr></thead>
        <tbody>
          <tr v-for="r in cobrables" :key="r.id_reservacion">
            <td data-col="Huésped">{{ r.huesped?.nombre }}</td>
            <td data-col="Habitación">{{ r.habitacion?.numero }}</td>
            <td data-col="Estado"><span class="pastilla" :class="r.estado">{{ r.estado }}</span></td>
            <td data-col=""><button class="enlace-accion" @click="elegir(r)">Ver / cobrar</button></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Recibo interno + registro de pago -->
    <div class="tarjeta panel-form">
      <div class="titulo-seccion">Recibo interno</div>
      <div v-if="!seleccion" class="vacio" style="padding:20px">Elige una reservación de la lista.</div>

      <template v-else-if="recibo">
        <p style="margin:0 0 4px"><strong>{{ recibo.reservacion.huesped?.nombre }}</strong></p>
        <p style="margin:0 0 14px;color:var(--tinta-suave);font-size:.85rem">
          Habitación {{ recibo.reservacion.habitacion?.numero }} · {{ recibo.noches }} noche(s)
        </p>

        <table style="margin-bottom:16px">
          <tbody>
            <tr><td>Precio por noche</td><td style="text-align:right">{{ pesos(recibo.precio_noche) }}</td></tr>
            <tr><td>Total habitación</td><td style="text-align:right">{{ pesos(recibo.total_habitacion) }}</td></tr>
            <tr><td>Pagado</td><td style="text-align:right">{{ pesos(recibo.total_pagado) }}</td></tr>
            <tr><td><strong>Saldo</strong></td><td style="text-align:right"><strong>{{ pesos(recibo.saldo) }}</strong></td></tr>
          </tbody>
        </table>

        <div class="titulo-seccion">Registrar pago</div>
        <div class="fila">
          <div class="campo"><label>Monto</label><input v-model="form.monto" type="number" min="1" placeholder="0.00" /></div>
          <div class="campo"><label>Fecha</label><input v-model="form.fecha" type="date" /></div>
        </div>
        <button class="btn" style="width:100%" @click="registrarPago">Registrar pago</button>
      </template>
    </div>
  </div>
</template>
