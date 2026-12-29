
import { api, records } from './services/api.js'
import { isAdminRoute } from './admin-routes.mjs'

const state = {
  token: localStorage.getItem('thltw_admin_token') || '',
  admin: JSON.parse(localStorage.getItem('thltw_admin_profile') || 'null'),
  page: 'overview',
  search: '',
  rows: [],
  categories: [],
  brands: [],
  stats: { categories: 0, brands: 0, products: 0 },
  resourceRows: [],
  dashboard: null,
  resourcePage: 1,
  tablePage: 1,
  statusFilter: '',
  busy: false,
}

const app = document.querySelector('#app')
const config = {
  categories: { title: 'Danh mục', singular: 'danh mục', icon: '◫', base: '/admin/categories', fields: ['name', 'slug', 'parent_id', 'description', 'image_path', 'sort_order', 'is_active'] },
  brands: { title: 'Thương hiệu', singular: 'thương hiệu', icon: '✳', base: '/admin/brands', fields: ['name', 'slug', 'description', 'logo_path', 'is_active'] },
  products: { title: 'Sản phẩm', singular: 'sản phẩm', icon: '▧', base: '/admin/products', fields: ['category_id', 'brand_id', 'name', 'slug', 'sku', 'description', 'price', 'sale_price', 'stock', 'unit', 'origin', 'is_active', 'is_featured'] },
  users: { title: 'Khách hàng', singular: 'khách hàng', icon: '♙', base: '/admin/users', fields: ['full_name', 'email', 'phone', 'address', 'status'] },
  orders: { title: 'Đơn hàng', singular: 'đơn hàng', icon: '▤', base: '/admin/orders', fields: ['status'] },
  promotions: { title: 'Khuyến mãi', singular: 'khuyến mãi', icon: '％', base: '/admin/promotions', fields: ['code', 'name', 'discount_type', 'discount_value', 'minimum_order_amount', 'maximum_discount_amount', 'usage_limit', 'starts_at', 'ends_at', 'is_active'] },
  'post-categories': { title: 'Danh mục bài viết', singular: 'danh mục bài viết', icon: '▦', base: '/admin/post-categories', fields: ['name', 'slug', 'description', 'is_active'] },
  posts: { title: 'Bài viết', singular: 'bài viết', icon: '▤', base: '/admin/posts', fields: ['post_category_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail_path', 'status', 'published_at'] },
  pages: { title: 'Trang đơn', singular: 'trang đơn', icon: '▧', base: '/admin/pages', fields: ['title', 'slug', 'content', 'status'] },
  menus: { title: 'Menu', singular: 'menu', icon: '☷', base: '/admin/menus', fields: ['name', 'location', 'is_active'] },
  banners: { title: 'Banner', singular: 'banner', icon: '▱', base: '/admin/banners', fields: ['title', 'image_path', 'link_url', 'alt_text', 'sort_order', 'starts_at', 'ends_at', 'is_active'] },
  contacts: { title: 'Liên hệ', singular: 'liên hệ', icon: '✉', base: '/admin/contacts', fields: ['status', 'admin_response'] },
  settings: { title: 'Cài đặt', singular: 'cài đặt', icon: '⚙', base: '/admin/settings', fields: [] },
  stock: { title: 'Kho hàng', singular: 'kho hàng', icon: '▥', base: '/admin/stock', fields: [] },
}
const esc = (value = '') => String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char])
const money = (value) => new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', maximumFractionDigits: 0 }).format(Number(value || 0))
const unwrap = (payload) => payload?.data?.data || payload?.data || []

function toast(message, kind = 'success') {
  const node = document.createElement('div')
  node.className = `toast ${kind}`
  node.textContent = message
  document.body.append(node)
  setTimeout(() => node.remove(), 3200)
}

function icon(name) {
  const paths = {
    home: '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>',
    category: '<rect x="3" y="3" width="8" height="8" rx="2"/><rect x="14" y="3" width="7" height="8" rx="2"/><rect x="3" y="14" width="8" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
    brand: '<path d="M12 3v18M3 12h18M5.64 5.64l12.72 12.72m0-12.72L5.64 18.36"/>',
    product: '<path d="M5 8h14l1 13H4L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
    trash: '<path d="M3 6h18M8 6V4h8v2m3 0-1 15H6L5 6m4 4v7m6-7v7"/>',
    logout: '<path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>',
    search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
    plus: '<path d="M12 5v14m-7-7h14"/>',
    arrow: '<path d="M7 17 17 7M7 7h10v10"/>',
  }
  return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">${paths[name] || ''}</svg>`
}

function loginView(message = '') {
  app.innerHTML = `
    <main class="login-page">
      <section class="login-art">
        <div class="art-top"><div class="brand-mark">v</div><span>vuonnha<span class="brand-dot">.</span></span></div>
        <div class="art-copy"><span class="eyebrow light">BẢNG ĐIỀU KHIỂN QUẢN TRỊ</span><h1>Tươi ngon<br>từ vườn nhà.</h1><p>Một góc nhỏ để chăm chút từng sản phẩm và đơn hàng.</p></div>
        <div class="fruit-orbit orbit-one"></div><div class="fruit-orbit orbit-two"></div><div class="fruit-ball ball-one">●</div><div class="fruit-ball ball-two">●</div><div class="fruit-ball ball-three">●</div>
        <div class="art-foot">THLTW · FRUIT SHOP <span>© 2026</span></div>
      </section>
      <section class="login-side">
        <div class="login-card"><div class="mobile-brand"><div class="brand-mark">v</div> vuonnha.</div>
          <span class="eyebrow">KHU VỰC QUẢN TRỊ</span><h2>Chào mừng trở lại</h2><p class="muted">Đăng nhập để tiếp tục quản lý cửa hàng.</p>
          <form id="login-form" class="form-stack">
            <label>Tên đăng nhập<input name="username" autocomplete="username" placeholder="Nhập tên đăng nhập" required></label>
            <label>Mật khẩu<input name="password" type="password" autocomplete="current-password" placeholder="Nhập mật khẩu" required></label>
            ${message ? `<div class="form-error">${esc(message)}</div>` : ''}
            <button class="button primary full" type="submit">Đăng nhập ${icon('arrow')}</button>
          </form>
          <div class="login-note"><span class="secure-dot"></span> Kết nối được bảo vệ bởi Laravel Sanctum</div>
        </div>
        <div class="login-side-foot">Vườn Nhà · Hệ thống quản trị</div>
      </section>
    </main>`
  document.querySelector('#login-form').addEventListener('submit', login)
}

async function login(event) {
  event.preventDefault()
  const form = new FormData(event.currentTarget)
  const button = event.currentTarget.querySelector('button')
  button.disabled = true
  button.textContent = 'Đang xác thực…'
  try {
    const result = await api('/admin/login', { method: 'POST', body: { username: form.get('username'), password: form.get('password') } })
    state.token = result.token
    state.admin = result.admin
    window.history.replaceState({}, '', '/admin')
    localStorage.setItem('thltw_admin_token', result.token)
    localStorage.setItem('thltw_admin_profile', JSON.stringify(result.admin))
    renderShell()
    await loadData()
    toast('Đăng nhập thành công')
  } catch (error) {
    loginView(error.message)
  }
}

function navItem(key, label, svg, badge = '') {
  return `<button class="nav-item ${state.page === key ? 'active' : ''}" data-page="${key}">${icon(svg)}<span>${label}</span>${badge ? `<small>${badge}</small>` : ''}</button>`
}

function renderShell() {
  if (!state.token && location.pathname !== '/admin/login') return loginView()
  if (location.pathname === '/admin/login') return loginView()
  app.innerHTML = `
    <div class="app-shell">
      <aside class="sidebar">
        <a class="logo" href="#"><div class="brand-mark">v</div><span>vuonnha<span class="brand-dot">.</span></span><small>ADMIN</small></a>
        <div class="side-caption">MENU CHÍNH</div>
        <nav class="side-nav">
          ${navItem('overview', 'Tổng quan', 'home')}
          <div class="side-caption nav-caption">QUẢN LÝ CỬA HÀNG</div>
          ${navItem('categories', 'Danh mục', 'category')}
          ${navItem('brands', 'Thương hiệu', 'brand')}
          ${navItem('products', 'Sản phẩm', 'product')}
          ${navItem('users', 'Khách hàng', 'brand')}
          ${navItem('orders', 'Đơn hàng', 'category')}
          ${navItem('promotions', 'Khuyến mãi', 'brand')}
          ${navItem('posts', 'Bài viết', 'category')}
          ${navItem('pages', 'Trang đơn', 'category')}
          ${navItem('menus', 'Menu', 'category')}
          ${navItem('banners', 'Banner', 'category')}
          ${navItem('contacts', 'Liên hệ', 'brand')}
          ${navItem('settings', 'Cài đặt', 'brand')}
          ${navItem('stock', 'Kho hàng', 'product')}
          <div class="side-caption nav-caption">HỆ THỐNG</div>
          ${navItem('trash', 'Đã xóa gần đây', 'trash')}
        </nav>
        <div class="sidebar-bottom"><div class="help-card"><div class="help-icon">✦</div><b>Cần hỗ trợ?</b><p>API Laravel đang kết nối tại cổng 8000.</p><a href="http://127.0.0.1:8000/api/products" target="_blank" rel="noreferrer">Kiểm tra API ${icon('arrow')}</a></div>
          <button class="profile-row" id="logout"><div class="avatar">${esc((state.admin?.full_name || 'A').slice(0, 1).toUpperCase())}</div><div class="profile-info"><b>${esc(state.admin?.full_name || state.admin?.username || 'Quản trị viên')}</b><small>${esc(state.admin?.role || 'admin')}</small></div><span class="logout-icon">${icon('logout')}</span></button>
        </div>
      </aside>
      <main class="main-area">
        <header class="topbar"><div class="breadcrumb"><span>Trang quản trị</span><i>/</i><b id="crumb">Tổng quan</b></div><div class="top-actions"><span class="date-chip">●&nbsp; Cửa hàng đang hoạt động</span><div class="top-avatar">${esc((state.admin?.full_name || 'A').slice(0, 1).toUpperCase())}</div></div></header>
        <section class="content" id="content"><div class="loading"><span class="spinner"></span> Đang tải dữ liệu cửa hàng…</div></section>
      </main>
    </div>`
  app.querySelectorAll('[data-page]').forEach((button) => button.addEventListener('click', () => {
    state.page = button.dataset.page
    state.search = ''
    state.resourcePage = 1
    state.tablePage = 1
    state.statusFilter = ''
    renderShell()
    loadData()
  }))
  document.querySelector('#logout').addEventListener('click', logout)
}

async function loadData() {
  if (!state.token) return
  const content = document.querySelector('#content')
  if (!content) return
  try {
    if (state.page === 'settings') {
      state.resourceRows = records(await api('/admin/settings', { token: state.token }))
      return renderSettings()
    }
    if (!['overview', 'categories', 'brands', 'products', 'trash'].includes(state.page)) {
      const query = new URLSearchParams({ per_page: '5', page: String(state.resourcePage), search: state.search })
      if (state.statusFilter) query.set('status', state.statusFilter)
      const result = await api(config[state.page].base + '?' + query, { token: state.token })
      state.resourceRows = records(result)
      if (state.page === 'orders' && /^\/admin\/orders\/\d+$/.test(location.pathname)) {
        state.selectedOrder = (await api(config.orders.base + '/' + location.pathname.split('/').pop(), { token: state.token })).data
        return renderOrderDetail()
      }
      return renderApiResource(state.page, result)
    }
    const results = await Promise.all([
      api('/admin/categories?per_page=100', { token: state.token }),
      api('/admin/brands?per_page=100', { token: state.token }),
      api('/admin/products?per_page=100', { token: state.token }),
    ])
    state.categories = records(results[0])
    state.brands = records(results[1])
    const allProducts = records(results[2])
    cachedProducts = allProducts
    state.stats = { categories: results[0]?.meta?.total ?? state.categories.length, brands: results[1]?.meta?.total ?? state.brands.length, products: results[2]?.meta?.total ?? allProducts.length }
    state.dashboard = (await api('/admin/dashboard', { token: state.token })).data
    if (state.page === 'trash') {
      const deleted = await Promise.all(['categories', 'brands', 'products'].map(async (type) => [type, records(await api(config[type].base + '/trashed?per_page=100', { token: state.token }))]))
      state.trashed = Object.fromEntries(deleted)
    }
    renderContent()
  } catch (error) {
    if (error.status === 401 || error.status === 403) {
      clearSession()
      loginView('Phiên đăng nhập hết hạn hoặc tài khoản chưa có quyền admin.')
      return
    }
    content.innerHTML = `<div class="empty-state"><div class="empty-icon">!</div><h3>Chưa tải được dữ liệu</h3><p>${esc(error.message)}</p><button class="button primary" id="retry">Thử lại</button></div>`
    document.querySelector('#retry')?.addEventListener('click', loadData)
  }
}

function renderApiResource(type, result) {
  const item = config[type]
  const rows = state.resourceRows
  const content = document.querySelector('#content')
  const keys = type === 'users' ? ['full_name', 'email', 'phone', 'status'] : type === 'orders' ? ['order_number', 'customer_name', 'placed_at', 'total', 'status'] : type === 'promotions' ? ['name', 'code', 'discount_type', 'usage_count', 'is_active'] : type === 'contacts' ? ['name', 'email', 'subject', 'status', 'created_at'] : type === 'stock' ? ['document_number', 'product_name', 'type', 'quantity', 'reason', 'recorded_at'] : type === 'menus' ? ['name', 'location', 'is_active'] : type === 'banners' ? ['title', 'image_path', 'starts_at', 'ends_at', 'is_active'] : ['title', 'slug', 'status', 'updated_at']
  const names = { full_name: 'Khách hàng', email: 'Email', phone: 'Điện thoại', status: 'Trạng thái', order_number: 'Mã đơn', customer_name: 'Khách hàng', placed_at: 'Ngày đặt', total: 'Tổng tiền', name: 'Tên', code: 'Mã', discount_type: 'Kiểu giảm', usage_count: 'Lượt dùng', subject: 'Chủ đề', created_at: 'Ngày tạo', document_number: 'Mã phiếu', product_name: 'Sản phẩm', quantity: 'Số lượng', type: 'Loại', reason: 'Lý do', recorded_at: 'Thời điểm', location: 'Vị trí', title: 'Tiêu đề', slug: 'Slug', updated_at: 'Cập nhật', image_path: 'Ảnh', starts_at: 'Bắt đầu', ends_at: 'Kết thúc', is_active: 'Hiển thị' }
  const currentPage = result?.current_page || 1
  const lastPage = result?.last_page || 1
  content.innerHTML = `<div class="page-heading"><div><span class="eyebrow">DỮ LIỆU TỪ LARAVEL</span><h1>${item.title}</h1><p>Đang đọc và cập nhật dữ liệu cơ sở dữ liệu cửa hàng.</p></div>${!['users', 'orders', 'contacts', 'stock'].includes(type) ? `<button class="button primary" id="create">${icon('plus')} Thêm ${item.singular}</button>` : ''}</div><div class="toolbar"><div class="searchbox">${icon('search')}<input id="api-search" value="${esc(state.search)}" placeholder="Tìm kiếm ${item.singular}..."></div>${type === 'orders' ? `<select id="status-filter"><option value="">Mọi trạng thái</option><option value="waiting_confirmation">Chờ xác nhận</option><option value="confirmed">Đã xác nhận</option><option value="shipping">Đang giao</option><option value="completed">Hoàn tất</option><option value="cancelled">Đã hủy</option></select>` : ''}<div class="toolbar-right"><span class="count-label"><b>${result?.total ?? rows.length}</b> bản ghi</span><button class="button outline" id="refresh">↻ Làm mới</button></div></div><div class="table-card"><div class="table-wrap"><table><thead><tr>${keys.map((key) => `<th>${names[key] || key}</th>`).join('')}<th>Thao tác</th></tr></thead><tbody>${rows.map((row) => `<tr>${keys.map((key) => `<td>${key === 'total' ? money(row[key]) : key === 'is_active' || key === 'status' ? esc(String(row[key])) : esc(row[key] ?? '—')}</td>`).join('')}<td><div class="row-actions">${type === 'orders' ? `<a class="button outline" href="/admin/orders/${row.id}">Chi tiết</a>` : type === 'stock' ? '' : `<button class="icon-action" data-edit="${row.id}">✎</button>${type === 'users' || type === 'contacts' ? '' : `<button class="icon-action danger" data-delete="${row.id}">⌫</button>`}`}</div></td></tr>`).join('') || `<tr><td colspan="${keys.length + 1}"><div class="table-empty">Không có dữ liệu ${item.singular} phù hợp.</div></td></tr>`}</tbody></table></div><div class="table-footer"><span>Trang ${currentPage} / ${lastPage} · dữ liệu Laravel</span><span><button class="button outline" id="api-prev" ${currentPage <= 1 ? 'disabled' : ''}>Trước</button> <button class="button outline" id="api-next" ${currentPage >= lastPage ? 'disabled' : ''}>Sau</button></span></div></div>`
  document.querySelector('#create')?.addEventListener('click', () => openEditor(type))
  document.querySelector('#refresh')?.addEventListener('click', loadData)
  document.querySelector('#api-search')?.addEventListener('change', async (event) => { state.search = event.target.value; state.resourcePage = 1; await loadData() })
  const statusFilter = document.querySelector('#status-filter')
  if (statusFilter) { statusFilter.value = state.statusFilter; statusFilter.addEventListener('change', async () => { state.statusFilter = statusFilter.value; state.resourcePage = 1; await loadData() }) }
  document.querySelector('#api-prev')?.addEventListener('click', async () => { state.resourcePage--; await loadData() })
  document.querySelector('#api-next')?.addEventListener('click', async () => { state.resourcePage++; await loadData() })
  content.querySelectorAll('[data-edit]').forEach((button) => button.addEventListener('click', () => openEditor(type, rows.find((row) => row.id === Number(button.dataset.edit)))))
  content.querySelectorAll('[data-delete]').forEach((button) => button.addEventListener('click', () => deleteResource(type, button.dataset.delete)))
}

async function deleteResource(type, id) {
  if (!confirm(`Xóa ${config[type].singular} này?`)) return
  try { await api(`${config[type].base}/${id}`, { method: 'DELETE', token: state.token }); toast('Đã xóa dữ liệu'); await loadData() } catch (error) { toast(error.message, 'error') }
}

function renderSettings() {
  const content = document.querySelector('#content')
  content.innerHTML = `<div class="page-heading"><div><span class="eyebrow">HỆ THỐNG</span><h1>Cài đặt cửa hàng</h1><p>Cấu hình đang lưu trong cơ sở dữ liệu.</p></div></div><div class="table-card"><form id="settings-form" class="form-grid" style="padding:22px">${state.resourceRows.map((row) => `<label>${esc(row.key)}<input name="${esc(row.key)}" value="${esc(row.value || '')}"></label>`).join('')}<label>Khóa cài đặt mới<input name="new_key" placeholder="Tên cấu hình"></label><button class="button primary" type="submit">Lưu cài đặt</button></form></div>`
  content.querySelector('#settings-form').addEventListener('submit', async (event) => { event.preventDefault(); const form = new FormData(event.currentTarget); const settings = [...state.resourceRows.map((row) => ({ key: row.key, value: form.get(row.key), type: row.type || 'text' }))]; if (form.get('new_key')) settings.push({ key: form.get('new_key'), value: '', type: 'text' }); try { state.resourceRows = records(await api('/admin/settings', { method: 'PUT', token: state.token, body: { settings } })); renderSettings(); toast('Đã lưu cài đặt') } catch (error) { toast(error.message, 'error') } })
}

function renderOrderDetail() {
  const order = state.selectedOrder
  const nextStatuses = { waiting_confirmation: ['confirmed', 'cancelled'], confirmed: ['shipping', 'cancelled'], shipping: ['completed', 'cancelled'], completed: [], cancelled: [] }[order.status] || []
  const content = document.querySelector('#content')
  content.innerHTML = `<div class="page-heading"><div><span class="eyebrow">CHI TIẾT ĐƠN HÀNG</span><h1>${esc(order.order_number)}</h1><p>${esc(order.customer_name)} · ${esc(order.customer_phone)}</p></div><select id="order-status" ${nextStatuses.length ? '' : 'disabled'}><option value="${esc(order.status)}">${esc(order.status)}</option>${nextStatuses.map((status) => `<option value="${status}">${status}</option>`).join('')}</select></div><div class="admin-stats"><article class="admin-card"><small>Người nhận</small><strong>${esc(order.customer_name)}</strong><small>${esc(order.customer_phone)}</small></article><article class="admin-card"><small>Địa chỉ giao hàng</small><strong>${esc(order.shipping_address || '—')}</strong></article><article class="admin-card"><small>Thanh toán</small><strong>${esc(order.payment_method || '—')}</strong><small>${esc(order.payment_status || '')}</small></article><article class="admin-card"><small>Ghi chú</small><strong>${esc(order.customer_note || 'Không có')}</strong></article></div><div class="table-card"><div class="table-wrap"><table><thead><tr><th>Sản phẩm</th><th>SKU</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead><tbody>${(order.items || []).map((row) => `<tr><td>${esc(row.product_name)}</td><td>${esc(row.product_sku || '—')}</td><td>${row.quantity}</td><td>${money(row.unit_price)}</td><td>${money(row.line_total)}</td></tr>`).join('')}</tbody></table></div><div class="table-footer">Tổng thanh toán: <b>${money(order.total)}</b></div></div>`
  const select = content.querySelector('#order-status'); select.addEventListener('change', async () => { const nextStatus = select.value; try { await api('/admin/orders/' + order.id, { method: 'PATCH', token: state.token, body: { status: nextStatus } }); toast('Đã cập nhật trạng thái'); await loadData() } catch (error) { toast(error.message, 'error'); select.value = order.status } })
}

function renderContent() {
  const titleMap = { overview: 'Tổng quan', categories: 'Danh mục', brands: 'Thương hiệu', products: 'Sản phẩm', users: 'Khách hàng', orders: 'Đơn hàng', promotions: 'Khuyến mãi', 'post-categories': 'Danh mục bài viết', posts: 'Bài viết', pages: 'Trang đơn', menus: 'Menu', banners: 'Banner', contacts: 'Liên hệ', settings: 'Cài đặt', stock: 'Kho hàng', trash: 'Đã xóa gần đây' }
  document.querySelector('#crumb').textContent = titleMap[state.page]
  if (state.page === 'overview') return renderOverview()
  if (state.page === 'trash') return renderTrash()
  return renderTable(state.page)
}

function renderOverview() {
  const content = document.querySelector('#content')
  const cards = [
    ['revenue', 'Doanh thu hoàn tất', 'brand', 'Tổng đơn hàng đã hoàn tất'],
    ['pending_orders', 'Đơn chờ xác nhận', 'category', 'Cần xử lý'],
    ['products', 'Sản phẩm', 'product', 'Mặt hàng trong cửa hàng'],
    ['members', 'Khách hàng', 'brand', 'Tài khoản thành viên'],
  ]
  const values = { revenue: money(state.dashboard?.revenue || 0), pending_orders: state.dashboard?.pending_orders || 0, products: state.dashboard?.products ?? state.stats.products, members: state.dashboard?.members || 0 }
  content.innerHTML = `
    <div class="page-heading"><div><span class="eyebrow">TỔNG QUAN CỬA HÀNG</span><h1>Chào buổi sáng, ${esc((state.admin?.full_name || 'quản trị viên').split(' ').slice(-1)[0])} <span class="wave">✳</span></h1><p>Mọi thứ vẫn đang xanh tốt. Đây là tình hình cửa hàng hôm nay.</p></div><span class="today-chip">${new Intl.DateTimeFormat('vi-VN', { weekday: 'long', day: '2-digit', month: 'long' }).format(new Date())}</span></div>
    <div class="hero-panel"><div class="hero-copy"><span class="eyebrow light">BẢNG ĐIỀU KHIỂN</span><h2>Chăm chút cửa hàng,<br>từng ngày thêm tươi.</h2><p>Quản lý danh mục, thương hiệu và sản phẩm ngay tại đây.</p><button class="button light-button" data-page="products">Xem sản phẩm ${icon('arrow')}</button></div><div class="hero-decor"><div class="hero-ring"></div><div class="hero-fruit fruit-a">●</div><div class="hero-fruit fruit-b">●</div><div class="hero-fruit fruit-c">●</div><div class="hero-leaf"></div></div></div>
    <div class="section-title"><div><h3>Tổng quan dữ liệu</h3><p>Thống kê đọc trực tiếp từ cơ sở dữ liệu</p></div><span class="live-label"><i></i> Cập nhật trực tiếp</span></div>
    <div class="stats-grid">${cards.map(([key, title, svg, sub], index) => `<button class="stat-card" data-page="${key === 'pending_orders' || key === 'revenue' || key === 'members' ? (key === 'members' ? 'users' : 'orders') : key}"><div class="stat-top"><span class="stat-icon tone-${index}">${icon(svg)}</span><span class="stat-arrow">${icon('arrow')}</span></div><span class="stat-number">${values[key]}</span><b>${title}</b><small>${sub}</small></button>`).join('')}</div>
    <div class="table-card"><div class="section-title"><div><h3>Đơn hàng gần đây</h3><p>Năm đơn mới nhất trong hệ thống</p></div><button class="button outline" data-page="orders">Xem tất cả</button></div><div class="table-wrap"><table><thead><tr><th>MÃ ĐƠN</th><th>KHÁCH HÀNG</th><th>NGÀY ĐẶT</th><th>TỔNG TIỀN</th><th>TRẠNG THÁI</th></tr></thead><tbody>${(state.dashboard?.recent_orders || []).map((row) => `<tr><td>${esc(row.order_number)}</td><td>${esc(row.customer_name)}</td><td>${row.placed_at ? new Date(row.placed_at).toLocaleDateString('vi-VN') : '—'}</td><td>${money(row.total)}</td><td>${esc(row.status)}</td></tr>`).join('') || '<tr><td colspan="5">Chưa có đơn hàng.</td></tr>'}</tbody></table></div></div>
    <div class="quick-row"><div><div class="quick-icon">✦</div><div><b>Bắt đầu quản lý</b><p>Chọn một mục ở thanh bên để thêm hoặc cập nhật dữ liệu.</p></div></div><span class="quick-keys">API SANCTUM <i>● ĐANG KẾT NỐI</i></span></div>`
  content.querySelectorAll('[data-page]').forEach((button) => button.addEventListener('click', () => {
    state.page = button.dataset.page
    state.search = ''
    renderShell()
    loadData()
  }))
}

function visibleRows(type) {
  const rows = type === 'categories' ? state.categories : type === 'brands' ? state.brands : recordsCacheProducts()
  const term = state.search.trim().toLocaleLowerCase('vi')
  return rows.filter((row) => !term || [row.name, row.slug, row.sku, row.description].some((value) => String(value || '').toLocaleLowerCase('vi').includes(term)))
}
let cachedProducts = []
function recordsCacheProducts() { return cachedProducts }

function renderTable(type) {
  const item = config[type]
  const allRows = visibleRows(type)
  const pageSize = 5
  const rows = allRows.slice((state.tablePage - 1) * pageSize, state.tablePage * pageSize)
  const content = document.querySelector('#content')
  content.innerHTML = `
    <div class="page-heading"><div><span class="eyebrow">QUẢN LÝ CỬA HÀNG</span><h1>${item.title}</h1><p>Thêm mới, chỉnh sửa và quản lý dữ liệu ${item.singular}.</p></div><button class="button primary" id="create">${icon('plus')} Thêm ${item.singular}</button></div>
    <div class="toolbar"><div class="searchbox">${icon('search')}<input id="search" placeholder="Tìm theo tên hoặc mã…" value="${esc(state.search)}"><kbd>⌘ K</kbd></div><div class="toolbar-right"><span class="count-label"><b>${allRows.length}</b> bản ghi</span><button class="button outline" id="refresh">↻&nbsp; Làm mới</button></div></div>
    <div class="table-card"><div class="table-wrap"><table><thead><tr>${tableHeaders(type)}</tr></thead><tbody>${rows.length ? rows.map((row) => tableRow(type, row)).join('') : `<tr><td colspan="8"><div class="table-empty"><span>${item.icon}</span><b>Chưa có ${item.singular} nào</b><small>Thêm bản ghi đầu tiên để bắt đầu.</small></div></td></tr>`}</tbody></table></div><div class="table-footer"><span>Trang ${state.tablePage} / ${Math.max(1, Math.ceil(allRows.length / pageSize))} · ${allRows.length} ${item.singular}</span><span><button class="button outline" id="table-prev" ${state.tablePage <= 1 ? 'disabled' : ''}>Trước</button> <button class="button outline" id="table-next" ${state.tablePage * pageSize >= allRows.length ? 'disabled' : ''}>Sau</button></span></div></div>`
  document.querySelector('#create').addEventListener('click', () => openEditor(type))
  document.querySelector('#search').addEventListener('input', (event) => {
    state.search = event.target.value
    state.tablePage = 1
    const pos = event.target.selectionStart
    renderTable(type)
    const input = document.querySelector('#search')
    input.focus(); input.setSelectionRange(pos, pos)
  })
  document.querySelector('#refresh').addEventListener('click', loadData)
  document.querySelector('#table-prev').addEventListener('click', () => { state.tablePage--; renderTable(type) })
  document.querySelector('#table-next').addEventListener('click', () => { state.tablePage++; renderTable(type) })
  content.querySelectorAll('[data-edit]').forEach((button) => button.addEventListener('click', () => openEditor(type, rows.find((row) => row.id === Number(button.dataset.edit)))))
  content.querySelectorAll('[data-delete]').forEach((button) => button.addEventListener('click', () => softDelete(type, button.dataset.delete)))
}

function tableHeaders(type) {
  if (type === 'products') return '<th>SẢN PHẨM</th><th>MÃ SKU</th><th>GIÁ BÁN</th><th>TỒN KHO</th><th>TRẠNG THÁI</th><th></th>'
  if (type === 'brands') return '<th>THƯƠNG HIỆU</th><th>ĐƯỜNG DẪN</th><th>SẢN PHẨM</th><th>TRẠNG THÁI</th><th></th>'
  return '<th>DANH MỤC</th><th>ĐƯỜNG DẪN</th><th>CẤP</th><th>SẮP XẾP</th><th>TRẠNG THÁI</th><th></th>'
}

function statusTag(active) {
  return `<span class="status ${active ? 'on' : 'off'}"><i></i>${active ? 'Đang hiển thị' : 'Đang ẩn'}</span>`
}

function tableRow(type, row) {
  const actions = `<div class="row-actions"><button class="icon-action" title="Chỉnh sửa" data-edit="${row.id}">✎</button><button class="icon-action danger" title="Xóa mềm" data-delete="${row.id}">⌫</button></div>`
  if (type === 'products') return `<tr><td><div class="entity-cell"><div class="entity-thumb product-thumb">✿</div><div><b>${esc(row.name)}</b><small>${esc(row.category?.name || 'Chưa phân loại')}</small></div></div></td><td><span class="code-pill">${esc(row.sku)}</span></td><td><b class="price-text">${money(row.sale_price || row.price)}</b>${row.sale_price ? `<small class="old-price">${money(row.price)}</small>` : ''}</td><td><span class="${Number(row.stock) < 10 ? 'low-stock' : ''}">${Number(row.stock || 0)} ${esc(row.unit || 'sp')}</span></td><td>${statusTag(row.is_active)}</td><td>${actions}</td></tr>`
  if (type === 'brands') return `<tr><td><div class="entity-cell"><div class="entity-thumb brand-thumb">${row.logo_path ? `<img src="${esc(row.logo_path)}" alt="">` : esc((row.name || 'T').slice(0, 1))}</div><div><b>${esc(row.name)}</b><small>${esc(row.description || 'Thương hiệu cửa hàng')}</small></div></div></td><td><span class="slug-text">/${esc(row.slug)}</span></td><td><span class="count-pill">${row.products_count ?? 0} sản phẩm</span></td><td>${statusTag(row.is_active)}</td><td>${actions}</td></tr>`
  const level = row.parent_id ? 'Danh mục con' : 'Danh mục cha'
  return `<tr><td><div class="entity-cell"><div class="entity-thumb category-thumb">${esc((row.name || 'D').slice(0, 1))}</div><div><b>${esc(row.name)}</b><small>${esc(row.description || 'Nhóm sản phẩm trái cây')}</small></div></div></td><td><span class="slug-text">/${esc(row.slug)}</span></td><td><span class="level-pill">${level}</span></td><td>${Number(row.sort_order || 0)}</td><td>${statusTag(row.is_active)}</td><td>${actions}</td></tr>`
}

function field(label, name, value = '', options = {}) {
  const required = options.required ? 'required' : ''
  const hint = options.hint ? `<small class="field-hint">${options.hint}</small>` : ''
  if (options.select) return `<label>${label}${required ? ' *' : ''}<select name="${name}" ${required}>${options.select.map(([val, title]) => `<option value="${esc(val)}" ${String(val) === String(value ?? '') ? 'selected' : ''}>${esc(title)}</option>`).join('')}</select>${hint}</label>`
  if (options.textarea) return `<label class="span-two">${label}<textarea name="${name}" rows="3" ${required}>${esc(value)}</textarea>${hint}</label>`
  const type = options.type || 'text'
  return `<label class="${options.full ? 'span-two' : ''}">${label}${required ? ' *' : ''}<input name="${name}" type="${type}" value="${esc(value)}" ${required} ${options.step ? `step="${options.step}"` : ''} ${options.min !== undefined ? `min="${options.min}"` : ''} placeholder="${esc(options.placeholder || '')}">${hint}</label>`
}

function editorFields(type, row = {}) {
  if (type === 'categories') return `
    ${field('Tên danh mục', 'name', row.name, { required: true })}
    ${field('Slug', 'slug', row.slug, { required: true })}
    ${field('Danh mục cha', 'parent_id', row.parent_id || '', { select: [['', 'Danh mục gốc'], ...state.categories.filter((x) => x.id !== row.id).map((x) => [x.id, x.name])] })}
    ${field('Thứ tự hiển thị', 'sort_order', row.sort_order ?? 0, { type: 'number', min: 0 })}
    ${field('Mô tả', 'description', row.description, { textarea: true })}
    ${field('Đường dẫn ảnh', 'image_path', row.image_path, { placeholder: '/images/danh-muc.jpg' })}
    ${field('Trạng thái', 'is_active', row.is_active ?? true, { select: [[1, 'Đang hiển thị'], [0, 'Đang ẩn']] })}`
  if (type === 'brands') return `
    ${field('Tên thương hiệu', 'name', row.name, { required: true })}
    ${field('Slug', 'slug', row.slug, { required: true })}
    ${field('Mô tả', 'description', row.description, { textarea: true })}
    ${field('Đường dẫn logo', 'logo_path', row.logo_path, { placeholder: '/images/thuong-hieu.jpg' })}
    ${field('Trạng thái', 'is_active', row.is_active ?? true, { select: [[1, 'Đang hiển thị'], [0, 'Đang ẩn']] })}`
  const definitions = {
    users: [['Họ và tên', 'full_name', 'text', true], ['Email', 'email', 'email', true], ['Điện thoại', 'phone'], ['Địa chỉ', 'address', 'textarea'], ['Trạng thái', 'status', 'select-user']],
    orders: [['Trạng thái đơn hàng', 'status', 'select-order']],
    promotions: [['Mã khuyến mãi', 'code', 'text', true], ['Tên chương trình', 'name', 'text', true], ['Kiểu giảm', 'discount_type', 'select-discount'], ['Giá trị giảm', 'discount_value', 'number', true], ['Đơn tối thiểu', 'minimum_order_amount', 'number'], ['Giảm tối đa', 'maximum_discount_amount', 'number'], ['Giới hạn lượt dùng', 'usage_limit', 'number'], ['Bắt đầu', 'starts_at', 'datetime-local'], ['Kết thúc', 'ends_at', 'datetime-local'], ['Đang áp dụng', 'is_active', 'select-active']],
    'post-categories': [['Tên danh mục', 'name', 'text', true], ['Slug', 'slug', 'text', true], ['Mô tả', 'description', 'textarea'], ['Đang hoạt động', 'is_active', 'select-active']],
    posts: [['Tiêu đề', 'title', 'text', true], ['Slug', 'slug', 'text', true], ['ID danh mục', 'post_category_id', 'number'], ['Mô tả ngắn', 'excerpt', 'textarea'], ['Nội dung', 'content', 'textarea', true], ['Ảnh đại diện', 'thumbnail_path'], ['Trạng thái', 'status', 'select-publish'], ['Ngày đăng', 'published_at', 'datetime-local']],
    pages: [['Tiêu đề', 'title', 'text', true], ['Slug', 'slug', 'text', true], ['Nội dung', 'content', 'textarea', true], ['Trạng thái', 'status', 'select-publish']],
    menus: [['Tên menu', 'name', 'text', true], ['Vị trí', 'location', 'text', true], ['Đang hoạt động', 'is_active', 'select-active']],
    banners: [['Tiêu đề', 'title', 'text', true], ['Đường dẫn ảnh', 'image_path', 'text', true], ['Liên kết', 'link_url'], ['Văn bản thay thế', 'alt_text'], ['Thứ tự', 'sort_order', 'number'], ['Bắt đầu', 'starts_at', 'datetime-local'], ['Kết thúc', 'ends_at', 'datetime-local'], ['Đang hiển thị', 'is_active', 'select-active']],
    contacts: [['Trạng thái xử lý', 'status', 'select-contact'], ['Phản hồi quản trị', 'admin_response', 'textarea']],
  }
  if (definitions[type]) return definitions[type].map(([label, name, kind = 'text', required = false]) => {
    if (kind.startsWith('select-')) {
      const values = { 'select-active': [[1, 'Đang bật'], [0, 'Đang tắt']], 'select-user': [[1, 'Đang hoạt động'], [0, 'Đã khóa']], 'select-order': [['waiting_confirmation', 'Chờ xác nhận'], ['confirmed', 'Đã xác nhận'], ['shipping', 'Đang giao'], ['completed', 'Hoàn tất'], ['cancelled', 'Đã hủy']], 'select-discount': [['percent', 'Phần trăm'], ['fixed', 'Số tiền']], 'select-publish': [['draft', 'Bản nháp'], ['published', 'Đã đăng']], 'select-contact': [['new', 'Mới'], ['read', 'Đã xem'], ['replied', 'Đã phản hồi'], ['closed', 'Đã đóng']] }
      return field(label, name, row[name] ?? values[kind][0][0], { required, select: values[kind] })
    }
    return field(label, name, row[name] ?? '', { required, type: kind === 'textarea' ? undefined : kind, textarea: kind === 'textarea' })
  }).join('')
  return `
    ${field('Tên sản phẩm', 'name', row.name, { required: true })}
    ${field('Slug', 'slug', row.slug, { required: true })}
    ${field('Danh mục', 'category_id', row.category_id ?? row.category?.id ?? '', { required: true, select: [['', 'Chọn danh mục'], ...state.categories.map((x) => [x.id, x.name])] })}
    ${field('Thương hiệu', 'brand_id', row.brand_id ?? row.brand?.id ?? '', { select: [['', 'Không chọn'], ...state.brands.map((x) => [x.id, x.name])] })}
    ${field('Mã SKU', 'sku', row.sku, { required: true })}
    ${field('Đơn vị', 'unit', row.unit || 'kg', { required: true })}
    ${field('Giá bán (₫)', 'price', row.price, { required: true, type: 'number', min: '0.01', step: '0.01' })}
    ${field('Giá khuyến mãi (₫)', 'sale_price', row.sale_price, { type: 'number', min: '0.01', step: '0.01' })}
    ${field('Tồn kho', 'stock', row.stock ?? 0, { type: 'number', min: 0 })}
    ${field('Xuất xứ', 'origin', row.origin)}
    ${field('Mô tả', 'description', row.description, { textarea: true })}
    ${field('Trạng thái', 'is_active', row.is_active ?? true, { select: [[1, 'Đang hiển thị'], [0, 'Đang ẩn']] })}
    ${field('Nổi bật', 'is_featured', row.is_featured ?? false, { select: [[0, 'Không'], [1, 'Có']] })}`
}

function openEditor(type, row = null) {
  const item = config[type]
  const overlay = document.createElement('div')
  overlay.className = 'modal-backdrop'
  overlay.innerHTML = `<section class="editor-modal"><div class="modal-head"><div><span class="eyebrow">${row ? 'CẬP NHẬT THÔNG TIN' : 'THÊM VÀO CỬA HÀNG'}</span><h2>${row ? 'Chỉnh sửa' : 'Thêm'} ${item.singular}</h2></div><button class="close-modal">×</button></div><form id="editor-form"><div class="form-grid">${editorFields(type, row || {})}</div><div class="modal-foot"><button type="button" class="button outline cancel">Hủy</button><button class="button primary" type="submit">${row ? 'Lưu thay đổi' : 'Tạo ' + item.singular}</button></div></form></section>`
  document.body.append(overlay)
  overlay.querySelector('.close-modal').onclick = () => overlay.remove()
  overlay.querySelector('.cancel').onclick = () => overlay.remove()
  overlay.addEventListener('click', (event) => { if (event.target === overlay) overlay.remove() })
  overlay.querySelector('#editor-form').addEventListener('submit', async (event) => {
    event.preventDefault()
    const form = new FormData(event.currentTarget)
    const body = {}
    for (const key of item.fields) {
      if (!form.has(key)) continue
      const value = form.get(key)
      if (['is_active', 'is_featured'].includes(key)) body[key] = value === '1'
      else if (['parent_id', 'brand_id', 'category_id', 'sort_order', 'stock'].includes(key)) body[key] = value === '' ? null : Number(value)
      else if (['price', 'sale_price'].includes(key)) body[key] = value === '' ? null : Number(value)
      else body[key] = value === '' ? null : value
    }
    const button = event.currentTarget.querySelector('button[type=submit]')
    button.disabled = true
    button.textContent = 'Đang lưu…'
    try {
      await api(`${item.base}${row ? '/' + row.id : ''}`, { method: row ? 'PUT' : 'POST', token: state.token, body })
      overlay.remove()
      toast(row ? 'Đã cập nhật thành công' : 'Đã thêm thành công')
      await loadData()
    } catch (error) {
      button.disabled = false
      button.textContent = row ? 'Lưu thay đổi' : `Tạo ${item.singular}`
      toast(error.message, 'error')
    }
  })
}

async function softDelete(type, id) {
  if (!window.confirm(`Chuyển ${config[type].singular} này vào danh sách đã xóa?`)) return
  try {
    await api(`${config[type].base}/${id}`, { method: 'DELETE', token: state.token })
    toast('Đã chuyển vào danh sách đã xóa')
    await loadData()
  } catch (error) { toast(error.message, 'error') }
}

function renderTrash() {
  const content = document.querySelector('#content')
  const entries = ['categories', 'brands', 'products'].flatMap((type) => (state.trashed?.[type] || []).map((row) => ({ type, item: config[type], row })))
  content.innerHTML = `<div class="page-heading"><div><span class="eyebrow">THÙNG RÁC</span><h1>Đã xóa gần đây</h1><p>Khôi phục bản ghi hoặc xóa vĩnh viễn khi không còn cần dùng.</p></div><span class="trash-total">${entries.length} mục đã xóa</span></div>
    <div class="table-card"><div class="table-wrap"><table><thead><tr><th>NỘI DUNG</th><th>LOẠI DỮ LIỆU</th><th>THỜI ĐIỂM XÓA</th><th></th></tr></thead><tbody>${entries.length ? entries.map(({ type, item, row }) => `<tr><td><div class="entity-cell"><div class="entity-thumb trash-thumb">${esc((row.name || '?').slice(0, 1))}</div><div><b>${esc(row.name)}</b><small>${esc(row.slug || '')}</small></div></div></td><td><span class="level-pill">${item.singular}</span></td><td>${row.deleted_at ? new Date(row.deleted_at).toLocaleString('vi-VN') : '—'}</td><td><div class="row-actions"><button class="button outline restore" data-restore="${type}:${row.id}">Khôi phục</button><button class="icon-action danger" title="Xóa vĩnh viễn" data-force="${type}:${row.id}">⌫</button></div></td></tr>`).join('') : '<tr><td colspan="4"><div class="table-empty"><span>✧</span><b>Thùng rác đang trống</b><small>Những mục xóa mềm sẽ hiển thị ở đây.</small></div></td></tr>'}</tbody></table></div><div class="table-footer"><span>Các bản ghi được xóa mềm trong hệ thống</span><span>Thao tác xóa vĩnh viễn không thể hoàn tác</span></div></div>`
  content.querySelectorAll('[data-restore]').forEach((button) => button.addEventListener('click', () => trashAction(button.dataset.restore, 'restore')))
  content.querySelectorAll('[data-force]').forEach((button) => button.addEventListener('click', () => trashAction(button.dataset.force, 'force')))
}

async function trashAction(value, action) {
  const [type, id] = value.split(':')
  const item = config[type]
  if (action === 'force' && !window.confirm('Xóa vĩnh viễn mục này? Thao tác này không thể hoàn tác.')) return
  try {
    await api(action === 'restore' ? `${item.base}/${id}/restore` : `${item.base}/${id}/force`, { method: action === 'restore' ? 'PATCH' : 'DELETE', token: state.token })
    toast(action === 'restore' ? 'Đã khôi phục dữ liệu' : 'Đã xóa vĩnh viễn')
    await loadData()
  } catch (error) { toast(error.message, 'error') }
}

function clearSession() {
  state.token = ''
  state.admin = null
  localStorage.removeItem('thltw_admin_token')
  localStorage.removeItem('thltw_admin_profile')
}

async function logout() {
  try { await api('/admin/logout', { method: 'POST', token: state.token }) } catch { /* Dọn phiên cục bộ trong mọi trường hợp */ }
  clearSession()
  loginView()
}

async function init() {
  const path = location.pathname.replace(/\/$/, '') || '/admin'
  if (path === '/admin/login') return loginView()
  if (path === '/admin/products/create') {
    state.page = 'products'
    if (!state.token) return loginView()
    renderShell()
    await loadData()
    openEditor('products')
    return
  }
  const route = path.match(/^\/admin(?:\/([^/]+))?$/)
  if (route?.[1] && config[route[1]]) state.page = route[1]
  if (/^\/admin\/orders\/[^/]+$/.test(path)) state.page = 'orders'
  if (/^\/admin\/products\/[^/]+\/edit$/.test(path)) state.page = 'products'
  if (!isAdminRoute(path)) return loginView('Không tìm thấy trang quản trị này.')
  if (!state.token) return loginView()
  renderShell()
  try {
    const result = await api('/admin/me', { token: state.token })
    state.admin = result.data || result.admin || result
    localStorage.setItem('thltw_admin_profile', JSON.stringify(state.admin))
  } catch {
    clearSession()
    return loginView('Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.')
  }
  await loadData()
  const editProduct = path.match(/^\/admin\/products\/(\d+)\/edit$/)
  if (editProduct) {
    const product = cachedProducts.find((row) => Number(row.id) === Number(editProduct[1]))
    if (product) openEditor('products', product)
    else toast('Không tìm thấy sản phẩm cần sửa.', 'error')
  }
}

init()
