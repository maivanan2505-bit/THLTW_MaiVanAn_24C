import { createServer } from 'node:http'
import { readFile } from 'node:fs/promises'
import { extname, resolve, sep } from 'node:path'
import { fileURLToPath } from 'node:url'
import { routes } from './src/admin-routes.mjs'

const root = resolve(fileURLToPath(new URL('.', import.meta.url)))
const port = Number(process.env.PORT || 3000)
const mime = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.mjs': 'text/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.svg': 'image/svg+xml',
}

createServer(async (request, response) => {
  try {
    const pathname = decodeURIComponent(new URL(request.url, 'http://localhost').pathname)
    const relative = pathname === '/' ? 'index.html' : pathname === '/admin.html' || routes.has(pathname) ? 'index.html' : pathname.startsWith('/admin/') ? 'index.html' : pathname.replace(/^\/+/, '')
    const target = resolve(root, relative)
    if (target !== root && !target.startsWith(root + sep)) {
      response.writeHead(403).end('Forbidden')
      return
    }
    const content = await readFile(target)
    response.writeHead(200, { 'Content-Type': mime[extname(target)] || 'application/octet-stream', 'Cache-Control': 'no-store' })
    response.end(content)
  } catch {
    response.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' })
    response.end('Không tìm thấy tệp giao diện.')
  }
}).listen(port, '127.0.0.1', () => {
  console.log('Trang cua hang: http://127.0.0.1:' + port)
  console.log('Trang admin: http://127.0.0.1:' + port + '/admin')
})
