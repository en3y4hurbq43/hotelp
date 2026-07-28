import axios from 'axios'

// Cliente unico para toda la app. La URL sale de .env para que en
// produccion (PASO 14) apunte al backend desplegado sin tocar codigo.
const http = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: { Accept: 'application/json' }
})

// Adjunta el token Sanctum en cada peticion.
http.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  // Cada petición cuenta como actividad (para el cierre por inactividad).
  if (token) localStorage.setItem('ultima_actividad', Date.now().toString())
  return config
})

// Si el token vencio o fue revocado, regresa al login.
http.interceptors.response.use(
  (res) => res,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      if (location.hash !== '#/login') location.href = '#/login'
    }
    return Promise.reject(error)
  }
)

// Convierte el 422 de Laravel en un texto legible para el usuario.
export function mensajeError(error) {
  const data = error.response?.data
  if (data?.errors) return Object.values(data.errors).flat().join(' ')
  if (data?.message) return data.message
  return 'No se pudo conectar con el servidor.'
}

export default http
