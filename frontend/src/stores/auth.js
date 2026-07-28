import { defineStore } from 'pinia'
import http from '../api/http'

// Minutos de inactividad antes de cerrar la sesión automáticamente.
const MINUTOS_INACTIVIDAD = 20

export const useAuth = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user') || 'null'),
    token: localStorage.getItem('token') || null
  }),

  getters: {
    autenticado: (s) => !!s.token,
    esGerente: (s) => s.user?.rol === 'gerente'
  },

  actions: {
    async login(email, password) {
      const { data } = await http.post('/login', { email, password })
      this.user = data.user
      this.token = data.token
      localStorage.setItem('token', data.token)
      localStorage.setItem('user', JSON.stringify(data.user))
      this.marcarActividad()
    },

    async logout() {
      try { await http.post('/logout') } catch (e) { /* el token ya no servía */ }
      this.user = null
      this.token = null
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      localStorage.removeItem('ultima_actividad')
    },

    // Registra el último momento en que el usuario hizo algo.
    marcarActividad() {
      localStorage.setItem('ultima_actividad', Date.now().toString())
    },

    // ¿La sesión venció por estar inactiva demasiado tiempo?
    sesionExpirada() {
      const ultima = Number(localStorage.getItem('ultima_actividad') || 0)
      if (!ultima) return false
      const limite = MINUTOS_INACTIVIDAD * 60 * 1000
      return Date.now() - ultima > limite
    }
  }
})
