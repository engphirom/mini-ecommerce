import axios from 'axios'

export const BACKEND_URL = import.meta.env.VITE_BACKEND_URL ?? 'http://localhost:8000'

export const imageUrl = (path: string | null, fallback = '/placeholder.png') => {
  if (!path) return fallback
  if (/^https?:\/\//.test(path)) return path
  return `${BACKEND_URL}${path.startsWith('/') ? '' : '/'}${path}`
}

const api = axios.create({
  baseURL: `${BACKEND_URL}/api`,
  headers: { Accept: 'application/json' },
  timeout: 10000,
})

export default api