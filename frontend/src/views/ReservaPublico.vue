<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import NavPublica from '../components/NavPublica.vue'
import FooterHotel from '../components/FooterHotel.vue'
import { buscarPorSlug, pesos } from '../data/habitaciones'
import { useAuth } from '../stores/auth'
import { postReserva } from '../api/publico'

const route = useRoute()
const router = useRouter()
const auth = useAuth()

const hab = computed(() => buscarPorSlug(route.params.slug))
const entrada = ref(route.query.entrada || '')
const salida = ref(route.query.salida || '')

const paso = ref(1)                 // 1 = datos, 2 = pago, 3 = confirmación
const idReserva = ref(null)
const errorGeneral = ref('')

const form = ref({ nombre: '', email: '', telefono: '' })
const erroresForm = ref({})

const noches = computed(() => {
  if (!entrada.value || !salida.value) return 0
  return Math.round((new Date(salida.value) - new Date(entrada.value)) / 86400000)
})
const total = computed(() => hab.value ? noches.value * hab.value.precio : 0)

const fechaLarga = (iso) => iso ? new Date(iso + 'T00:00:00').toLocaleDateString('es-MX', { day: '2-digit', month: 'long', year: 'numeric' }) : ''

// --- Paso 1: validar datos del huésped ---
function irAPago() {
  const e = {}
  if (!form.value.nombre || form.value.nombre.trim().length < 3) e.nombre = 'Escribe tu nombre completo.'
  if (!/^\S+@\S+\.\S+$/.test(form.value.email)) e.email = 'Escribe un correo válido.'
  if (noches.value < 1) e.fechas = 'Las fechas no son válidas.'
  erroresForm.value = e
  if (Object.keys(e).length) return
  paso.value = 2
  nextTick(cargarPayPal)
}

// --- Paso 2: PayPal ---
const clientId = import.meta.env.VITE_PAYPAL_CLIENT_ID || 'test'
const pagando = ref(false)

function cargarPayPal() {
  // Cargar el SDK de PayPal una sola vez
  if (window.paypal) return renderBotones()
  const s = document.createElement('script')
  s.src = `https://www.paypal.com/sdk/js?client-id=${clientId}&currency=MXN`
  s.onload = renderBotones
  s.onerror = () => { errorGeneral.value = 'No se pudo cargar PayPal. Revisa tu conexión o el Client ID.' }
  document.head.appendChild(s)
}

function renderBotones() {
  const cont = document.getElementById('paypal-botones')
  if (!cont || !window.paypal) return
  cont.innerHTML = ''
  window.paypal.Buttons({
    createOrder: (data, actions) => actions.order.create({
      purchase_units: [{
        description: `${hab.value.nombre} · ${noches.value} noche(s)`,
        amount: { value: total.value.toFixed(2), currency_code: 'MXN' }
      }]
    }),
    onApprove: async (data, actions) => {
      pagando.value = true
      try {
        const orden = await actions.order.capture()
        await registrarReserva(orden.id)
      } catch (e) {
        errorGeneral.value = 'El pago se aprobó pero hubo un problema al guardar la reserva. Contáctanos con tu comprobante.'
      } finally {
        pagando.value = false
      }
    },
    onError: () => { errorGeneral.value = 'Ocurrió un error con el pago. Intenta de nuevo.' }
  }).render('#paypal-botones')
}

async function registrarReserva(orderId) {
  try {
    const resp = await postReserva({
      numero: hab.value.numero,
      fecha_entrada: entrada.value,
      fecha_salida: salida.value,
      nombre: form.value.nombre,
      email: form.value.email,
      telefono: form.value.telefono,
      monto: total.value,
      paypal_order_id: orderId
    })
    idReserva.value = resp.id_reservacion
    paso.value = 3
    window.scrollTo({ top: 0 })
  } catch (e) {
    const msg = e?.data?.errors ? Object.values(e.data.errors).flat().join(' ') : (e?.data?.message || 'No se pudo registrar la reserva.')
    errorGeneral.value = msg
  }
}
</script>

<template>
<div class="pub">
  <NavPublica />

  <main class="pub-contenido" v-if="hab">
    <section class="pub-seccion" style="max-width:960px">

      <!-- Indicador de pasos -->
      <div class="rv-pasos">
        <span :class="{ act: paso >= 1, done: paso > 1 }">1 · Tus datos</span>
        <span :class="{ act: paso >= 2, done: paso > 2 }">2 · Pago</span>
        <span :class="{ act: paso >= 3 }">3 · Confirmación</span>
      </div>

      <div v-if="errorGeneral" class="rv-error">{{ errorGeneral }}</div>

      <div class="rv-grid" v-if="paso < 3">
        <!-- Columna izquierda: formulario o pago -->
        <div class="rv-form">
          <template v-if="paso === 1">
            <h2>Datos del huésped</h2>
            <p v-if="!auth.autenticado" class="rv-cuenta">
              ¿Ya tienes cuenta?
              <a href="#" @click.prevent="router.push('/cuenta/acceso')">Inicia sesión</a>
              y tu reservación quedará guardada en “Mis reservaciones”.
            </p>
            <div class="campo">
              <label>Nombre completo</label>
              <input v-model="form.nombre" placeholder="Como aparece en tu identificación" />
              <small v-if="erroresForm.nombre" class="rv-msg">{{ erroresForm.nombre }}</small>
            </div>
            <div class="campo">
              <label>Correo electrónico</label>
              <input v-model="form.email" type="email" placeholder="tucorreo@ejemplo.com" />
              <small v-if="erroresForm.email" class="rv-msg">{{ erroresForm.email }}</small>
            </div>
            <div class="campo">
              <label>Teléfono (opcional)</label>
              <input v-model="form.telefono" placeholder="449 123 4567" />
            </div>
            <small v-if="erroresForm.fechas" class="rv-msg">{{ erroresForm.fechas }}</small>
            <button class="pub-btn-amb" style="width:100%;margin-top:8px" @click="irAPago">Continuar al pago</button>
          </template>

          <template v-else>
            <h2>Pago seguro</h2>
            <p class="rv-nota">Pago procesado por PayPal. Al completarlo, tu reservación queda registrada al instante.</p>
            <div class="rv-datos-mini">
              <div><strong>{{ form.nombre }}</strong></div>
              <div>{{ form.email }}</div>
            </div>
            <div v-if="pagando" class="rv-pagando">Procesando tu pago…</div>
            <div id="paypal-botones"></div>
            <button class="rv-volver" @click="paso = 1">← Corregir mis datos</button>
          </template>
        </div>

        <!-- Columna derecha: resumen -->
        <aside class="rv-resumen">
          <img :src="hab.foto" :alt="hab.nombre" />
          <div class="rv-resumen-cuerpo">
            <span class="pub-meta">{{ hab.tipo }} · Hab. {{ hab.numero }}</span>
            <h3>{{ hab.nombre }}</h3>
            <div class="rv-linea"><span>Llegada</span><strong>{{ fechaLarga(entrada) }}</strong></div>
            <div class="rv-linea"><span>Salida</span><strong>{{ fechaLarga(salida) }}</strong></div>
            <div class="rv-linea"><span>Noches</span><strong>{{ noches }}</strong></div>
            <div class="rv-linea"><span>{{ pesos(hab.precio) }} × {{ noches }}</span><strong>{{ pesos(total) }}</strong></div>
            <div class="rv-total"><span>Total</span><strong>{{ pesos(total) }}</strong></div>
            <small>Impuestos incluidos</small>
          </div>
        </aside>
      </div>

      <!-- Paso 3: confirmación -->
      <div v-else class="rv-ok">
        <div class="rv-check">✓</div>
        <h1>¡Reservación confirmada!</h1>
        <p>Gracias, {{ form.nombre.split(' ')[0] }}. Tu reservación <strong>#{{ idReserva }}</strong> quedó registrada.</p>
        <div class="rv-ok-detalle">
          <div><small>Habitación</small><strong>{{ hab.nombre }}</strong></div>
          <div><small>Llegada</small><strong>{{ fechaLarga(entrada) }}</strong></div>
          <div><small>Salida</small><strong>{{ fechaLarga(salida) }}</strong></div>
          <div><small>Total pagado</small><strong>{{ pesos(total) }}</strong></div>
        </div>
        <p class="rv-nota">Enviamos los detalles a {{ form.email }}. Te esperamos en Hotel Las Palmas.</p>
        <button class="pub-btn-amb" @click="router.push('/')">Volver al inicio</button>
      </div>

    </section>
  </main>

  <div v-else class="pub-seccion" style="text-align:center;padding:80px 20px">
    <h1 style="color:var(--palma)">Habitación no encontrada</h1>
    <button class="pub-btn-linea" style="margin-top:20px" @click="router.push('/habitaciones')">Ver habitaciones</button>
  </div>

  <FooterHotel />
</div>
</template>

<style scoped>
.rv-pasos { display: flex; gap: 8px; justify-content: center; margin-bottom: 26px; flex-wrap: wrap; }
.rv-pasos span { font-size: .82rem; color: var(--tinta-suave); padding: 6px 16px; border-radius: 30px; background: #fff; border: 1px solid var(--arena-3); }
.rv-pasos span.act { color: var(--palma); border-color: var(--palma); font-weight: 600; }
.rv-pasos span.done { background: var(--palma); color: #fff; border-color: var(--palma); }
.rv-error { background: #f7e6df; color: #c0492f; border: 1px solid #e0a58f; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; }
.rv-grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 28px; align-items: start; }
.rv-form { background: #fff; border: 1px solid var(--arena-3); border-radius: 16px; padding: 26px; }
.rv-form h2 { font-family: Fraunces, serif; color: var(--palma); font-size: 1.3rem; margin: 0 0 18px; }
.rv-msg { color: #c0492f; font-size: .78rem; }
.rv-nota { color: var(--tinta-suave); font-size: .85rem; margin: 0 0 16px; }
.rv-datos-mini { background: var(--arena); border-radius: 10px; padding: 12px 14px; margin-bottom: 18px; font-size: .9rem; }
.rv-datos-mini div:first-child { color: var(--palma); }
.rv-datos-mini div:last-child { color: var(--tinta-suave); font-size: .84rem; }
.rv-pagando { text-align: center; padding: 12px; color: var(--ambar); font-weight: 600; }
.rv-volver { margin-top: 14px; background: none; border: none; color: var(--tinta-suave); cursor: pointer; font-size: .82rem; text-decoration: underline; }
.rv-resumen { background: #fff; border: 1px solid var(--arena-3); border-radius: 16px; overflow: hidden; position: sticky; top: 84px; }
.rv-resumen img { width: 100%; aspect-ratio: 16/10; object-fit: cover; display: block; }
.rv-resumen-cuerpo { padding: 18px 20px 22px; }
.rv-resumen-cuerpo h3 { font-family: Fraunces, serif; color: var(--palma); font-size: 1.2rem; margin: 4px 0 14px; }
.rv-linea { display: flex; justify-content: space-between; padding: 7px 0; font-size: .88rem; color: var(--tinta-suave); }
.rv-linea strong { color: var(--tinta); font-weight: 600; }
.rv-total { display: flex; justify-content: space-between; border-top: 1px solid var(--arena-3); margin-top: 8px; padding-top: 12px; }
.rv-total span { color: var(--tinta); font-weight: 600; }
.rv-total strong { font-family: Fraunces, serif; font-size: 1.4rem; color: var(--palma); }
.rv-resumen-cuerpo small { color: var(--tinta-suave); font-size: .74rem; }
.rv-ok { text-align: center; background: #fff; border: 1px solid var(--arena-3); border-radius: 18px; padding: 50px 30px; max-width: 620px; margin: 0 auto; }
.rv-check { width: 64px; height: 64px; border-radius: 50%; background: var(--verde-bg, #e7f5ec); color: var(--verde, #2e9e5b); font-size: 2rem; display: grid; place-items: center; margin: 0 auto 18px; }
.rv-ok h1 { font-family: Fraunces, serif; color: var(--palma); margin: 0 0 10px; }
.rv-ok-detalle { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin: 24px 0; text-align: left; background: var(--arena); border-radius: 12px; padding: 20px; }
.rv-ok-detalle small { display: block; font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: var(--tinta-suave); }
.rv-ok-detalle strong { color: var(--palma); }
@media (max-width: 820px) { .rv-grid { grid-template-columns: 1fr; } .rv-ok-detalle { grid-template-columns: 1fr; } }
.rv-cuenta { background: var(--arena); border-radius: 8px; padding: 10px 14px; font-size: .84rem; color: var(--tinta-suave); margin: 0 0 16px; }
.rv-cuenta a { color: var(--ambar); font-weight: 600; }
</style>
