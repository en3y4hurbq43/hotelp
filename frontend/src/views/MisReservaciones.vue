<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import HeroPublico from '../components/HeroPublico.vue'
import FooterHotel from '../components/FooterHotel.vue'
import { useAuth } from '../stores/auth'
import http, { mensajeError } from '../api/http'

const router = useRouter()
const auth = useAuth()

const reservas = ref([])
const cargando = ref(true)
const error = ref('')
const aviso = ref('')

async function cargar() {
  cargando.value = true
  try {
    const { data } = await http.get('/mis-reservaciones')
    reservas.value = data
  } catch (e) {
    error.value = mensajeError(e)
  } finally {
    cargando.value = false
  }
}

async function cancelar(r) {
  if (!confirm('¿Seguro que quieres cancelar esta reservación?')) return
  aviso.value = ''; error.value = ''
  try {
    await http.patch(`/mis-reservaciones/${r.id_reservacion}/cancelar`)
    aviso.value = 'Reservación cancelada.'
    cargar()
  } catch (e) {
    error.value = mensajeError(e)
  }
}

async function salir() {
  await auth.logout()
  router.push('/')
}

const pesos = (n) => Number(n).toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 })
const fecha = (iso) => new Date(iso + 'T00:00:00').toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' })
const totalPagado = (r) => (r.pagos || []).reduce((s, p) => s + Number(p.monto), 0)
const cancelable = (r) => !['finalizada', 'cancelada'].includes(r.estado) && r.fecha_entrada >= new Date().toISOString().slice(0,10)

onMounted(cargar)
</script>

<template>
<div class="pub">
  <NavPublica />
  <HeroPublico titulo="Mis reservaciones" :subtitulo="'Hola, ' + (auth.user?.name || '')" />

  <main class="pub-contenido">
    <section class="pub-seccion">
      <div class="mr-top">
        <p style="color:var(--tinta-suave);margin:0">Aquí ves tus estancias y su estado.</p>
        <button class="pub-btn-linea" @click="salir">Cerrar sesión</button>
      </div>

      <div v-if="aviso" class="aviso ok" style="margin-bottom:14px">{{ aviso }}</div>
      <div v-if="error" class="aviso error" style="margin-bottom:14px">{{ error }}</div>

      <div v-if="cargando" class="vacio">Cargando tus reservaciones…</div>

      <div v-else-if="reservas.length === 0" class="mr-vacio">
        <p>Todavía no tienes reservaciones.</p>
        <button class="pub-btn-amb" @click="router.push('/habitaciones')">Ver habitaciones</button>
      </div>

      <div v-else class="mr-lista">
        <article v-for="r in reservas" :key="r.id_reservacion" class="mr-card">
          <div class="mr-info">
            <span class="mr-estado" :class="r.estado">{{ r.estado }}</span>
            <h3>Habitación {{ r.habitacion?.numero }} · {{ r.habitacion?.tipo }}</h3>
            <div class="mr-fechas">
              <span>🗓 {{ fecha(r.fecha_entrada) }} → {{ fecha(r.fecha_salida) }}</span>
            </div>
            <div class="mr-pago" v-if="totalPagado(r) > 0">Pagado: <strong>{{ pesos(totalPagado(r)) }}</strong></div>
            <div class="mr-folio">Folio #{{ r.id_reservacion }}</div>
          </div>
          <div class="mr-acciones">
            <button v-if="cancelable(r)" class="mr-cancelar" @click="cancelar(r)">Cancelar</button>
          </div>
        </article>
      </div>
    </section>
  </main>
  <FooterHotel />
</div>
</template>

<style scoped>
.mr-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
.mr-vacio { text-align: center; padding: 50px 20px; background: #fff; border: 1px solid var(--arena-3); border-radius: 16px; }
.mr-vacio p { color: var(--tinta-suave); margin: 0 0 18px; }
.mr-lista { display: flex; flex-direction: column; gap: 14px; }
.mr-card { background: #fff; border: 1px solid var(--arena-3); border-radius: 14px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
.mr-estado { display: inline-block; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; padding: 3px 10px; border-radius: 20px; margin-bottom: 8px; }
.mr-estado.reservada { background: #e7f5ec; color: #2e9e5b; }
.mr-estado.ocupada { background: #f7e6df; color: #c0492f; }
.mr-estado.finalizada { background: #eee7d9; color: #7a756a; }
.mr-estado.cancelada { background: #f7e6df; color: #c0492f; }
.mr-info h3 { font-family: Fraunces, serif; color: var(--palma); font-size: 1.15rem; margin: 0 0 8px; }
.mr-fechas { color: var(--tinta); font-size: .9rem; }
.mr-pago { color: var(--tinta-suave); font-size: .85rem; margin-top: 6px; }
.mr-pago strong { color: var(--palma); }
.mr-folio { color: var(--tinta-suave); font-size: .75rem; margin-top: 6px; }
.mr-cancelar { background: none; border: 1px solid #c0492f; color: #c0492f; padding: 8px 16px; border-radius: 30px; cursor: pointer; font: inherit; font-size: .85rem; }
.mr-cancelar:hover { background: #c0492f; color: #fff; }
@media (max-width: 560px) { .mr-card { flex-direction: column; align-items: flex-start; } }
</style>
