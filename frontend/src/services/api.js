const API_ROOT = (window.__THLTW_API_URL__ || 'http://127.0.0.1:8000/api').replace(/\/$/, '')

export class ApiError extends Error {
  constructor(message, status, body = {}) {
    super(message)
    this.status = status
    this.body = body
  }
}

export async function api(path, { method = 'GET', token, body, params } = {}) {
  const query = params ? `?${new URLSearchParams(Object.entries(params).filter(([, value]) => value !== '' && value != null))}` : ''
  const headers = { Accept: 'application/json' }
  if (body !== undefined) headers['Content-Type'] = 'application/json'
  if (token) headers.Authorization = `Bearer ${token}`

  let response
  try {
    response = await fetch(`${API_ROOT}${path}${query}`, {
      method,
      headers,
      ...(body !== undefined ? { body: JSON.stringify(body) } : {}),
    })
  } catch {
    throw new ApiError('Không kết nối được Laravel. Hãy kiểm tra php artisan serve.', 0)
  }

  const payload = response.status === 204 ? null : await response.json().catch(() => null)
  if (!response.ok) {
    const fieldMessage = payload?.errors ? Object.values(payload.errors).flat()[0] : null
    throw new ApiError(fieldMessage || payload?.message || `API trả lỗi ${response.status}`, response.status, payload || {})
  }
  return payload
}

export function records(payload) {
  if (Array.isArray(payload)) return payload
  return payload?.data || []
}