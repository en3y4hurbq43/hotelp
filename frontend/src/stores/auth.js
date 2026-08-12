import { defineStore } from 'pinia'
import http from '../api/http'

export const useAuth = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user') || 'null'),
    token: localStorage.getItem('token') || null
  }),

  getters: {
    autenticado: (s) => !!s.token,
    esGerente: (s) => s.user?.rol === 'gerente',
    esCliente: (s) => s.user?.rol === 'cliente',
    esEmpleado: (s) => ['recepcionista', 'gerente'].includes(s.user?.rol)
  },

  actions: {
    async login(email, password) {
      const { data } = await http.post('/login', { email, password })
      this.user = data.user
      this.token = data.token
      localStorage.setItem('token', data.token)
      localStorage.setItem('user', JSON.stringify(data.user))
    },

    async registro(datos) {
      const { data } = await http.post('/auth/registro', datos)
      this.user = data.user
      this.token = data.token
      localStorage.setItem('token', data.token)
      localStorage.setItem('user', JSON.stringify(data.user))
      this.marcarActividad()
    },

    async logout() {
      try { await http.post('/logout') } catch (e) { /* el token ya no servia */ }
      this.user = null
      this.token = null
      localStorage.removeItem('token')
      localStorage.removeItem('user')
    }
  }
})
