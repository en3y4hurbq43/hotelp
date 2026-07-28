import { createRouter, createWebHashHistory } from 'vue-router'
import { useAuth } from '../stores/auth'

const routes = [
  // ---------- SITIO PÚBLICO del hotel (como un sitio de hotel real) ----------
  { path: '/', name: 'inicio', component: () => import('../views/LandingView.vue'), meta: { publica: true } },
  { path: '/habitaciones', name: 'pub-habitaciones', component: () => import('../views/HabitacionesPublico.vue'), meta: { publica: true } },
  { path: '/habitaciones/:slug', name: 'pub-habitacion-detalle', component: () => import('../views/HabitacionDetalle.vue'), meta: { publica: true } },
  { path: '/promociones', name: 'pub-promociones', component: () => import('../views/PromocionesPublico.vue'), meta: { publica: true } },
  { path: '/promociones/:slug', name: 'pub-promocion-detalle', component: () => import('../views/PromocionDetalle.vue'), meta: { publica: true } },
  { path: '/reservar/:slug', name: 'pub-reservar', component: () => import('../views/ReservaPublico.vue'), meta: { publica: true } },
  { path: '/servicios', name: 'pub-servicios', component: () => import('../views/ServiciosPublico.vue'), meta: { publica: true } },
  { path: '/eventos', name: 'pub-eventos', component: () => import('../views/EventosPublico.vue'), meta: { publica: true } },
  { path: '/galeria', name: 'pub-galeria', component: () => import('../views/GaleriaPublico.vue'), meta: { publica: true } },
  { path: '/contacto', name: 'pub-contacto', component: () => import('../views/ContactoPublico.vue'), meta: { publica: true } },
  { path: '/login', name: 'login', component: () => import('../views/LoginView.vue'), meta: { publica: true } },

  // ---------- PANEL INTERNO (requiere sesión) ----------
  { path: '/panel', name: 'dashboard', component: () => import('../views/DashboardView.vue'),
    meta: { requiereAuth: true, titulo: 'Dashboard general', subtitulo: 'Resumen del día en el hotel' } },
  { path: '/panel/reservaciones', name: 'reservaciones', component: () => import('../views/ReservacionesView.vue'),
    meta: { requiereAuth: true, titulo: 'Gestión de reservaciones', subtitulo: 'Crea, edita y da seguimiento a las estancias' } },
  { path: '/panel/huespedes', name: 'huespedes', component: () => import('../views/HuespedesView.vue'),
    meta: { requiereAuth: true, titulo: 'Huéspedes', subtitulo: 'Registro y consulta de huéspedes' } },
  { path: '/panel/habitaciones', name: 'habitaciones', component: () => import('../views/HabitacionesView.vue'),
    meta: { requiereAuth: true, titulo: 'Habitaciones', subtitulo: 'Catálogo, precios y estado de las habitaciones' } },
  { path: '/panel/pagos', name: 'pagos', component: () => import('../views/PagosView.vue'),
    meta: { requiereAuth: true, titulo: 'Pagos y recibos', subtitulo: 'Cobros y estado de cuenta de cada reservación' } },
  { path: '/panel/usuarios', name: 'usuarios', component: () => import('../views/UsuariosView.vue'),
    meta: { requiereAuth: true, soloGerente: true, titulo: 'Usuarios del sistema', subtitulo: 'Cuentas y roles del personal' } },
  { path: '/panel/reportes', name: 'reportes', component: () => import('../views/ReportesView.vue'),
    meta: { requiereAuth: true, soloGerente: true, titulo: 'Reportes', subtitulo: 'Ocupación e ingresos por periodo' } },

  { path: '/:pathMatch(.*)*', redirect: '/' }
]

const router = createRouter({
  history: createWebHashHistory(),
  routes,
  scrollBehavior() { return { top: 0 } }
})

router.beforeEach((to) => {
  const auth = useAuth()

  // Cierre por inactividad: si la sesión venció, se cierra antes de entrar.
  if (auth.autenticado && auth.sesionExpirada()) {
    auth.logout()
    if (to.meta.requiereAuth) return { name: 'login', query: { expirada: '1' } }
  }

  if (to.meta.requiereAuth && !auth.autenticado) return { name: 'login' }
  if (to.name === 'login' && auth.autenticado) return { name: 'dashboard' }
  if (to.meta.soloGerente && !auth.esGerente) return { name: 'dashboard' }

  // Cada navegación cuenta como actividad.
  if (auth.autenticado) auth.marcarActividad()
  return true
})

export default router
