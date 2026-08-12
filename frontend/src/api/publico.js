/* Llamadas a los endpoints PÚBLICOS del sitio (no requieren sesión).
   Se usa fetch directo para no arrastrar el interceptor de auth. */
const BASE = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

export async function getSitio(path) {
  const r = await fetch(BASE + path, { headers: { Accept: 'application/json' } })
  if (!r.ok) throw new Error('HTTP ' + r.status)
  return r.json()
}

export async function postReserva(datos) {
  const token = localStorage.getItem('token')
  const headers = { 'Content-Type': 'application/json', Accept: 'application/json' }
  if (token) headers.Authorization = `Bearer ${token}`
  const r = await fetch(BASE + '/sitio/reservar', {
    method: 'POST',
    headers,
    body: JSON.stringify(datos)
  })
  const data = await r.json().catch(() => ({}))
  if (!r.ok) throw { data, status: r.status }
  return data
}

export async function postRecuperar(email) {
  const r = await fetch(BASE + '/auth/recuperar', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ email })
  })
  const data = await r.json().catch(() => ({}))
  if (!r.ok && r.status !== 404) throw { data, status: r.status }
  return data
}

export async function postRestablecer(datos) {
  const r = await fetch(BASE + '/auth/restablecer', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify(datos)
  })
  const data = await r.json().catch(() => ({}))
  if (!r.ok) throw { data, status: r.status }
  return data
}
