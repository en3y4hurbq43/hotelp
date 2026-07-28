<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { getSitio } from '../api/publico'

const props = defineProps({
  numero: { type: String, required: true },   // número de habitación (enlaza con la BD)
  precio: { type: Number, required: true },
  slug:   { type: String, default: '' }        // para el botón de reservar en línea
})

const router = useRouter()

const cargando = ref(true)
const sinConexion = ref(false)
const ocupadas = ref(new Set())   // noches ocupadas: 'YYYY-MM-DD'
const entrada = ref(null)
const salida = ref(null)

function reservarEnLinea() {
  router.push(`/reservar/${props.slug}?entrada=${entrada.value}&salida=${salida.value}`)
}

const hoy = new Date(); hoy.setHours(0, 0, 0, 0)
const cursor = ref({ y: hoy.getFullYear(), m: hoy.getMonth() })

const MESES = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']
const DIAS = ['L','M','M','J','V','S','D']

const fmt = (d) => d.toISOString().slice(0, 10)

// Carga los rangos ocupados de esta habitación desde el backend
onMounted(async () => {
  try {
    const lista = await getSitio('/sitio/habitaciones')
    const hab = lista.find(h => h.numero === props.numero)
    if (!hab) { cargando.value = false; return }
    const data = await getSitio(`/sitio/habitaciones/${hab.id_habitacion}/ocupadas`)
    const set = new Set()
    for (const r of data.ocupadas) {
      // Noches ocupadas = [entrada, salida)  → el día de salida queda libre
      let d = new Date(r.fecha_entrada + 'T00:00:00')
      const fin = new Date(r.fecha_salida + 'T00:00:00')
      while (d < fin) { set.add(fmt(d)); d.setDate(d.getDate() + 1) }
    }
    ocupadas.value = set
  } catch (e) {
    // Si el backend no está corriendo, el calendario se muestra igual (todo libre)
    sinConexion.value = true
  } finally {
    cargando.value = false
  }
})

// Construye la cuadrícula de un mes
function mes(y, m) {
  const primero = new Date(y, m, 1)
  const arranque = (primero.getDay() + 6) % 7   // lunes = 0
  const dias = new Date(y, m + 1, 0).getDate()
  const celdas = []
  for (let i = 0; i < arranque; i++) celdas.push(null)
  for (let d = 1; d <= dias; d++) {
    const fecha = new Date(y, m, d)
    const iso = fmt(fecha)
    celdas.push({
      dia: d, iso,
      pasado: fecha < hoy,
      ocupado: ocupadas.value.has(iso)
    })
  }
  return celdas
}

const mesIzq = computed(() => ({ y: cursor.value.y, m: cursor.value.m, celdas: mes(cursor.value.y, cursor.value.m) }))
const mesDer = computed(() => {
  const d = new Date(cursor.value.y, cursor.value.m + 1, 1)
  return { y: d.getFullYear(), m: d.getMonth(), celdas: mes(d.getFullYear(), d.getMonth()) }
})

function anterior() {
  const d = new Date(cursor.value.y, cursor.value.m - 1, 1)
  if (d < new Date(hoy.getFullYear(), hoy.getMonth(), 1)) return
  cursor.value = { y: d.getFullYear(), m: d.getMonth() }
}
function siguiente() {
  const d = new Date(cursor.value.y, cursor.value.m + 1, 1)
  cursor.value = { y: d.getFullYear(), m: d.getMonth() }
}

// ¿Hay alguna noche ocupada entre dos fechas? (para no permitir rangos que crucen ocupados)
function rangoLibre(desde, hasta) {
  let d = new Date(desde + 'T00:00:00')
  const fin = new Date(hasta + 'T00:00:00')
  while (d < fin) { if (ocupadas.value.has(fmt(d))) return false; d.setDate(d.getDate() + 1) }
  return true
}

function elegir(celda) {
  if (!celda || celda.pasado || celda.ocupado) return
  if (!entrada.value || (entrada.value && salida.value)) {
    entrada.value = celda.iso; salida.value = null
  } else if (celda.iso > entrada.value) {
    if (rangoLibre(entrada.value, celda.iso)) salida.value = celda.iso
    else { entrada.value = celda.iso; salida.value = null }
  } else {
    entrada.value = celda.iso; salida.value = null
  }
}

function claseCelda(celda) {
  if (!celda) return 'vacia'
  if (celda.pasado) return 'pasado'
  if (celda.ocupado) return 'ocupado'
  if (celda.iso === entrada.value || celda.iso === salida.value) return 'extremo'
  if (entrada.value && salida.value && celda.iso > entrada.value && celda.iso < salida.value) return 'rango'
  return 'libre'
}

const noches = computed(() => {
  if (!entrada.value || !salida.value) return 0
  return Math.round((new Date(salida.value) - new Date(entrada.value)) / 86400000)
})
const total = computed(() => noches.value * props.precio)

const fechaLarga = (iso) => new Date(iso + 'T00:00:00').toLocaleDateString('es-MX', { day: '2-digit', month: 'long', year: 'numeric' })
const pesos = (n) => n.toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 })

function limpiar() { entrada.value = null; salida.value = null }

const waLink = computed(() => {
  const msg = `Hola, quiero reservar la habitación ${props.numero} del ${entrada.value} al ${salida.value} (${noches.value} noche(s)).`
  return 'https://wa.me/524497654321?text=' + encodeURIComponent(msg)
})
</script>

<template>
  <div class="cal">
    <div class="cal-head">
      <h3>Consulta disponibilidad</h3>
      <p v-if="sinConexion" class="cal-aviso">No se pudo conectar con el sistema; el calendario se muestra sin ocupaciones.</p>
      <p v-else class="cal-sub">Los días marcados no están disponibles. Elige tu llegada y tu salida.</p>
    </div>

    <div v-if="cargando" class="cal-cargando">Cargando disponibilidad…</div>

    <template v-else>
      <div class="cal-nav">
        <button @click="anterior" aria-label="Mes anterior">‹</button>
        <button @click="siguiente" aria-label="Mes siguiente">›</button>
      </div>

      <div class="cal-meses">
        <div v-for="M in [mesIzq, mesDer]" :key="M.y + '-' + M.m" class="cal-mes">
          <div class="cal-titulo">{{ MESES[M.m] }} {{ M.y }}</div>
          <div class="cal-dias-sem">
            <span v-for="(d, i) in DIAS" :key="i">{{ d }}</span>
          </div>
          <div class="cal-grid">
            <button v-for="(c, i) in M.celdas" :key="i" class="cal-celda" :class="claseCelda(c)"
                    :disabled="!c || c.pasado || c.ocupado" @click="elegir(c)">
              <span v-if="c">{{ c.dia }}</span>
            </button>
          </div>
        </div>
      </div>

      <div class="cal-leyenda">
        <span><i class="p libre"></i> Disponible</span>
        <span><i class="p ocupado"></i> Ocupado</span>
        <span><i class="p sel"></i> Tu selección</span>
      </div>

      <!-- Resumen de la selección -->
      <div v-if="entrada && salida" class="cal-resumen">
        <div class="cal-fechas">
          <div><small>Llegada</small><strong>{{ fechaLarga(entrada) }}</strong></div>
          <div><small>Salida</small><strong>{{ fechaLarga(salida) }}</strong></div>
        </div>
        <div class="cal-total">
          <span>{{ noches }} noche(s) · {{ pesos(precio) }} c/u</span>
          <strong>{{ pesos(total) }}</strong>
        </div>
        <p class="cal-nota">Para confirmar tu reservación, contáctanos. Nuestro equipo la registra al momento.</p>
        <div class="cal-acciones">
          <button v-if="slug" class="cal-btn-linea-pago" @click="reservarEnLinea">Reservar y pagar en línea</button>
          <a class="cal-btn-wa" :href="waLink" target="_blank" rel="noopener">Reservar por WhatsApp</a>
          <a class="cal-btn-tel" href="tel:+524491234567">Llamar (449) 123 4567</a>
        </div>
        <button class="cal-limpiar" @click="limpiar">Cambiar fechas</button>
      </div>
      <div v-else class="cal-pista">
        Selecciona tu fecha de llegada en el calendario.
      </div>
    </template>
  </div>
</template>

<style scoped>
.cal { background: #fff; border: 1px solid var(--arena-3, #e8dfcc); border-radius: 16px; padding: 22px; position: sticky; top: 84px; }
.cal-head h3 { font-family: Fraunces, serif; color: var(--palma, #1c3d33); font-size: 1.2rem; margin: 0 0 4px; }
.cal-sub, .cal-aviso { font-size: .82rem; color: var(--tinta-suave, #6f6a5f); margin: 0 0 14px; }
.cal-aviso { color: #b5762f; }
.cal-cargando { text-align: center; padding: 30px; color: var(--tinta-suave, #6f6a5f); }
.cal-nav { display: flex; justify-content: flex-end; gap: 6px; margin-bottom: 6px; }
.cal-nav button { width: 30px; height: 30px; border: 1px solid var(--arena-3, #e8dfcc); background: #fff; border-radius: 6px; cursor: pointer; font-size: 1.1rem; line-height: 1; color: var(--palma, #1c3d33); }
.cal-nav button:hover { background: var(--arena, #f6f0e4); }
.cal-meses { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.cal-titulo { text-align: center; font-weight: 600; color: var(--palma, #1c3d33); font-size: .9rem; margin-bottom: 8px; text-transform: capitalize; }
.cal-dias-sem { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; margin-bottom: 4px; }
.cal-dias-sem span { text-align: center; font-size: .68rem; color: var(--tinta-suave, #6f6a5f); font-weight: 600; }
.cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; }
.cal-celda { aspect-ratio: 1; border: none; background: none; border-radius: 6px; font-size: .8rem; cursor: pointer; color: var(--tinta, #23201b); padding: 0; }
.cal-celda.vacia { visibility: hidden; }
.cal-celda.libre:hover { background: var(--arena, #f6f0e4); }
.cal-celda.pasado { color: #ccc; cursor: not-allowed; }
.cal-celda.ocupado { color: #c0492f; text-decoration: line-through; background: #f7e6df; cursor: not-allowed; }
.cal-celda.extremo { background: var(--palma, #1c3d33); color: #fff; font-weight: 600; }
.cal-celda.rango { background: #d8e4dc; border-radius: 0; }
.cal-leyenda { display: flex; gap: 16px; justify-content: center; margin: 14px 0 0; font-size: .74rem; color: var(--tinta-suave, #6f6a5f); }
.cal-leyenda span { display: inline-flex; align-items: center; gap: 5px; }
.p { width: 10px; height: 10px; border-radius: 3px; display: inline-block; }
.p.libre { background: var(--arena, #f6f0e4); border: 1px solid #d8ccb2; }
.p.ocupado { background: #f7e6df; border: 1px solid #e0a58f; }
.p.sel { background: var(--palma, #1c3d33); }
.cal-pista { text-align: center; margin-top: 16px; padding: 14px; background: var(--arena, #f6f0e4); border-radius: 10px; font-size: .85rem; color: var(--tinta-suave, #6f6a5f); }
.cal-resumen { margin-top: 18px; border-top: 1px solid var(--arena-3, #e8dfcc); padding-top: 16px; }
.cal-fechas { display: flex; gap: 12px; }
.cal-fechas > div { flex: 1; background: var(--arena, #f6f0e4); border-radius: 8px; padding: 10px 12px; }
.cal-fechas small { display: block; font-size: .68rem; text-transform: uppercase; letter-spacing: .08em; color: var(--tinta-suave, #6f6a5f); }
.cal-fechas strong { font-size: .82rem; color: var(--palma, #1c3d33); text-transform: capitalize; }
.cal-total { display: flex; justify-content: space-between; align-items: baseline; margin: 14px 0 4px; }
.cal-total span { font-size: .82rem; color: var(--tinta-suave, #6f6a5f); }
.cal-total strong { font-family: Fraunces, serif; font-size: 1.4rem; color: var(--palma, #1c3d33); }
.cal-nota { font-size: .78rem; color: var(--tinta-suave, #6f6a5f); margin: 8px 0 14px; }
.cal-acciones { display: flex; flex-direction: column; gap: 8px; }
.cal-btn-linea-pago { background: var(--palma, #1c3d33); color: #fff; border: none; padding: 11px; border-radius: 8px; font: inherit; font-weight: 600; cursor: pointer; }
.cal-btn-linea-pago:hover { background: #2f5c4d; }
.cal-btn-wa { background: var(--ambar, #c8873c); color: #fff; text-align: center; padding: 11px; border-radius: 8px; text-decoration: none; font-weight: 600; }
.cal-btn-wa:hover { background: #b5762f; }
.cal-btn-tel { border: 1px solid var(--palma, #1c3d33); color: var(--palma, #1c3d33); text-align: center; padding: 10px; border-radius: 8px; text-decoration: none; font-weight: 500; }
.cal-btn-tel:hover { background: var(--palma, #1c3d33); color: #fff; }
.cal-limpiar { width: 100%; margin-top: 8px; background: none; border: none; color: var(--tinta-suave, #6f6a5f); font-size: .8rem; cursor: pointer; text-decoration: underline; }

@media (max-width: 560px) { .cal-meses { grid-template-columns: 1fr; } }
</style>
