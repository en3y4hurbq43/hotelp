<script setup>
import { ref, computed, onMounted } from 'vue'
import http from '../api/http'

const habitaciones = ref([])
const reservaciones = ref([])
const cargando = ref(true)
const hoy = new Date().toISOString().slice(0, 10)

const disponibles = computed(() => habitaciones.value.filter(h => h.estado === 'disponible').length)
const total = computed(() => habitaciones.value.length)
const reservacionesHoy = computed(() =>
  reservaciones.value.filter(r => r.fecha_entrada === hoy && ['reservada', 'ocupada'].includes(r.estado)).length)
const checkinsPendientes = computed(() =>
  reservaciones.value.filter(r => r.fecha_entrada === hoy && r.estado === 'reservada').length)

// Ingresos del día: suma del precio de las habitaciones ocupadas hoy
const ingresosDia = computed(() =>
  reservaciones.value
    .filter(r => r.estado === 'ocupada')
    .reduce((s, r) => s + Number(r.habitacion?.precio || 0), 0))

const recientes = computed(() => reservaciones.value.slice(0, 6))

const pesos = (n) => Number(n).toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 })
const fecha = (f) => new Date(f + 'T00:00:00').toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric' })

onMounted(async () => {
  try {
    const [h, r] = await Promise.all([http.get('/habitaciones'), http.get('/reservaciones')])
    habitaciones.value = h.data
    reservaciones.value = r.data
  } finally { cargando.value = false }
})
</script>

<template>
  <div v-if="cargando" class="vacio">Cargando…</div>

  <template v-else>
    <!-- 4 métricas -->
    <div class="rejilla k4" style="margin-bottom:18px">
      <div class="tarjeta metrica">
        <div class="etiqueta">Habitaciones disponibles</div>
        <div class="valor">{{ disponibles }} / {{ total }}</div>
      </div>
      <div class="tarjeta metrica">
        <div class="etiqueta">Reservaciones de hoy</div>
        <div class="valor">{{ reservacionesHoy }}</div>
      </div>
      <div class="tarjeta metrica">
        <div class="etiqueta">Check-ins pendientes</div>
        <div class="valor">{{ checkinsPendientes }}</div>
      </div>
      <div class="tarjeta metrica">
        <div class="etiqueta">Ingresos del día</div>
        <div class="valor">{{ pesos(ingresosDia) }}</div>
      </div>
    </div>

    <!-- Estado de habitaciones -->
    <div class="tarjeta" style="margin-bottom:18px">
      <div class="titulo-seccion">Estado de habitaciones</div>
      <div class="habs">
        <div v-for="h in habitaciones" :key="h.id_habitacion" class="hab" :class="h.estado"
             :title="`Habitación ${h.numero} — ${h.estado}`">
          {{ h.numero }}
        </div>
      </div>
      <div class="leyenda">
        <span><i class="punto v"></i> Disponible</span>
        <span><i class="punto r"></i> Ocupada</span>
        <span><i class="punto a"></i> Mantenimiento</span>
      </div>
    </div>

    <!-- Reservaciones recientes -->
    <div class="tarjeta">
      <div class="titulo-seccion">Reservaciones recientes</div>
      <div v-if="!recientes.length" class="vacio" style="padding:20px">Aún no hay reservaciones.</div>
      <table v-else>
        <thead>
          <tr><th>Huésped</th><th>Habitación</th><th>Check-in</th><th>Check-out</th><th>Estado</th></tr>
        </thead>
        <tbody>
          <tr v-for="r in recientes" :key="r.id_reservacion">
            <td data-col="Huésped">{{ r.huesped?.nombre }}</td>
            <td data-col="Habitación">{{ r.habitacion?.numero }} · {{ r.habitacion?.tipo }}</td>
            <td data-col="Check-in">{{ fecha(r.fecha_entrada) }}</td>
            <td data-col="Check-out">{{ fecha(r.fecha_salida) }}</td>
            <td data-col="Estado"><span class="pastilla" :class="r.estado">{{ r.estado }}</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </template>
</template>
