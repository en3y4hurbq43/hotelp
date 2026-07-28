<script setup>
import { ref, computed } from 'vue'
import http, { mensajeError } from '../api/http'

const hoy = new Date()
const primerDia = new Date(hoy.getFullYear(), hoy.getMonth(), 1).toISOString().slice(0, 10)

const tipo = ref('ocupacion')
const desde = ref(primerDia)
const hasta = ref(hoy.toISOString().slice(0, 10))
const ocupacion = ref(null)
const ingresos = ref(null)
const semanas = ref([])       // desglose semanal para la gráfica y la tabla
const cargando = ref(false)
const error = ref('')

const maxOcup = computed(() => Math.max(...semanas.value.map(s => s.porcentaje), 1))

async function generar() {
  error.value = ''
  if (hasta.value < desde.value) { error.value = 'La fecha final no puede ser anterior a la inicial.'; return }
  cargando.value = true
  try {
    const params = { desde: desde.value, hasta: hasta.value }
    const [o, i] = await Promise.all([
      http.get('/reportes/ocupacion', { params }),
      http.get('/reportes/ingresos', { params })
    ])
    ocupacion.value = o.data
    ingresos.value = i.data
    await desglosePorSemana()
  } catch (e) { error.value = mensajeError(e) }
  finally { cargando.value = false }
}

// Divide el rango en semanas y consulta ocupación e ingresos de cada una,
// para armar la gráfica de barras y la tabla del wireframe.
async function desglosePorSemana() {
  semanas.value = []
  const inicio = new Date(desde.value + 'T00:00:00')
  const fin = new Date(hasta.value + 'T00:00:00')
  let cursor = new Date(inicio)
  let n = 1
  while (cursor <= fin && n <= 8) {
    const sDesde = cursor.toISOString().slice(0, 10)
    const finSemana = new Date(cursor); finSemana.setDate(finSemana.getDate() + 6)
    const sHasta = (finSemana > fin ? fin : finSemana).toISOString().slice(0, 10)
    const params = { desde: sDesde, hasta: sHasta }
    const [o, i] = await Promise.all([
      http.get('/reportes/ocupacion', { params }),
      http.get('/reportes/ingresos', { params })
    ])
    semanas.value.push({
      etiqueta: `Sem ${n}`,
      ocupadas: o.data.habitaciones_ocupadas,
      total: o.data.total_habitaciones,
      porcentaje: o.data.porcentaje_ocupacion,
      ingresos: i.data.total_ingresos
    })
    cursor.setDate(cursor.getDate() + 7)
    n++
  }
}

const pesos = (n) => Number(n).toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 })
const imprimir = () => window.print()
</script>

<template>
  <div v-if="error" class="aviso error">{{ error }}</div>

  <!-- Filtros -->
  <div class="tarjeta" style="margin-bottom:16px">
    <div class="barra-filtros">
      <div>
        <label>Tipo de reporte</label>
        <select v-model="tipo">
          <option value="ocupacion">Ocupación</option>
          <option value="ingresos">Ingresos</option>
        </select>
      </div>
      <div><label>Desde</label><input v-model="desde" type="date" /></div>
      <div><label>Hasta</label><input v-model="hasta" type="date" /></div>
      <div><button class="btn" :disabled="cargando" @click="generar">{{ cargando ? 'Generando…' : 'Generar reporte' }}</button></div>
    </div>
  </div>

  <div v-if="!semanas.length" class="vacio tarjeta">
    Elige un periodo y genera el reporte.
  </div>

  <div v-else class="tarjeta">
    <div class="titulo-seccion">
      {{ tipo === 'ingresos' ? 'Ingresos por semana' : 'Ocupación por semana (%)' }}
    </div>

    <!-- Gráfica de barras -->
    <div class="grafica">
      <div v-for="s in semanas" :key="s.etiqueta" class="col">
        <div class="barra-g"
             :style="{ height: (tipo === 'ingresos'
               ? (s.ingresos / Math.max(...semanas.map(x => x.ingresos), 1) * 100)
               : (s.porcentaje / maxOcup * 100)) + '%' }"></div>
        <div class="cap">{{ s.etiqueta }}</div>
      </div>
    </div>

    <!-- Tabla de resultados -->
    <table style="margin-top:20px">
      <thead>
        <tr><th>Periodo</th><th>Habitaciones ocupadas</th><th>Ocupación</th><th>Ingresos</th></tr>
      </thead>
      <tbody>
        <tr v-for="s in semanas" :key="s.etiqueta">
          <td data-col="Periodo">{{ s.etiqueta }}</td>
          <td data-col="Ocupadas">{{ s.ocupadas }} / {{ s.total }}</td>
          <td data-col="Ocupación">{{ s.porcentaje }}%</td>
          <td data-col="Ingresos">{{ pesos(s.ingresos) }}</td>
        </tr>
      </tbody>
    </table>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:16px">
      <button class="btn-linea btn-chico" @click="imprimir">Imprimir</button>
    </div>
  </div>
</template>
