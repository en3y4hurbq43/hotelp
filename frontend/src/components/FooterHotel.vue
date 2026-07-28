<script setup>
import { useRouter } from 'vue-router'
import { useAuth } from '../stores/auth'

const router = useRouter()
const auth = useAuth()

// Los enlaces "Explora" llevan a las páginas públicas del hotel.
function irASeccion(ruta) {
  router.push('/' + ruta)
}
</script>

<template>
  <footer class="ft">
    <div class="ft-cols">
      <div class="ft-marca">
        <div class="ft-logo">Hotel Las Palmas</div>
        <p>Descanso y hospitalidad en el corazón de Aguascalientes.</p>
      </div>
      <div>
        <h4>Explora</h4>
        <button class="ft-link" @click="irASeccion('habitaciones')">Habitaciones</button>
        <button class="ft-link" @click="irASeccion('promociones')">Promociones</button>
        <button class="ft-link" @click="irASeccion('servicios')">Servicios</button>
        <button class="ft-link" @click="irASeccion('eventos')">Eventos</button>
        <button class="ft-link" @click="irASeccion('galeria')">Galería</button>
        <button class="ft-link" @click="irASeccion('contacto')">Contacto</button>
      </div>
      <div>
        <h4>Contacto</h4>
        <p>Av. de las Palmas 123<br>Centro, Aguascalientes</p>
        <p>(449) 123 4567</p>
      </div>
      <div>
        <h4>Horario</h4>
        <p>Recepción 24 horas</p>
        <p>Check-in 15:00 · Check-out 12:00</p>
      </div>
    </div>
    <div class="ft-base">
      <span>© 2026 Hotel Las Palmas · Aguascalientes, México</span>
      <button v-if="auth.autenticado" class="ft-acceso" @click="router.push('/')">Ver página de inicio</button>
      <button v-else class="ft-acceso" @click="router.push('/login')">Acceso empleados</button>
    </div>
  </footer>
</template>

<style scoped>
.ft { background: #16302a; color: #cdd8ce; padding: 56px 40px 26px; }
.ft-cols { max-width: 1180px; margin: 0 auto; display: grid; grid-template-columns: 1.6fr 1fr 1fr 1fr; gap: 34px;
  padding-bottom: 36px; border-bottom: 1px solid rgba(255,255,255,.12); }
.ft-logo { font-family: Fraunces, Georgia, serif; color: #fff; font-size: 1.3rem; font-weight: 600; }
.ft-marca p { color: #9db0a3; font-size: .9rem; margin-top: 10px; max-width: 260px; }
.ft h4 { color: #fff; font-size: .8rem; letter-spacing: .12em; text-transform: uppercase; margin: 0 0 14px; }
.ft p { color: #9db0a3; font-size: .9rem; margin: 0 0 8px; line-height: 1.6; }
.ft-link { display: block; background: none; border: none; padding: 0 0 8px; color: #9db0a3; font: inherit;
  font-size: .9rem; cursor: pointer; text-align: left; }
.ft-link:hover { color: #e0a95a; }
.ft-base { max-width: 1180px; margin: 22px auto 0; display: flex; justify-content: space-between; align-items: center;
  flex-wrap: wrap; gap: 12px; font-size: .82rem; color: #7d9187; }
.ft-acceso { background: none; border: 1px solid rgba(255,255,255,.2); color: #cdd8ce; padding: 7px 15px;
  border-radius: 20px; cursor: pointer; font: inherit; font-size: .82rem; }
.ft-acceso:hover { border-color: #e0a95a; color: #e0a95a; }

@media (max-width: 820px) { .ft-cols { grid-template-columns: 1fr 1fr; } }
@media (max-width: 560px) { .ft { padding: 44px 20px 24px; } .ft-cols { grid-template-columns: 1fr; } }
</style>
