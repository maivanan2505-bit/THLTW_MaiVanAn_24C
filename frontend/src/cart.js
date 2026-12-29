import { api, records } from './services/api.js'

const app = document.querySelector('#cart-app')
const state = { token: localStorage.getItem('thltw_member_token') || '', member: JSON.parse(localStorage.getItem('thltw_member_profile') || 'null'), cart: { id: null, items: [], total_quantity: 0, total_amount: 0 }, products: [], selected: new Set(), coupon: null }
const money = (amount) => new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', maximumFractionDigits: 0 }).format(Number(amount || 0))
const esc = (value = '') => String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char])

function toast(message) {
  const node = document.createElement('div')
  node.className = 'cart-toast'
  node.textContent = message
  document.body.append(node)
  setTimeout(() => node.remove(), 2600)
}

function loginView(error = '') {
  app.innerHTML = `
    <main class="cart-login"><section class="member-card">
      <div class="cart-brand"><span class="cart-brand-mark">v</span> vuonnha.</div>
      <h1>Dang nhap thanh vien</h1><p>Dang nhap de xem va cap nhat gio hang.</p>
      <form class="member-form" id="member-login">
        <label>Email<input name="email" type="email" autocomplete="email" required></label>
        <label>Mat khau<input name="password" type="password" autocomplete="current-password" required></label>
        <button type="submit">Dang nhap</button>
      </form>${error ? `<div class="cart-error">${esc(error)}</div>` : ''}
    </section></main>`
  document.querySelector('#member-login').addEventListener('submit', login)
}

async function login(event) {
  event.preventDefault()
  const form = new FormData(event.currentTarget)
  try {
    const result = await api('/auth/login', { method: 'POST', body: { email: form.get('email'), password: form.get('password') } })
    state.token = result.token
    state.member = result.member
    localStorage.setItem('thltw_member_token', result.token)
    localStorage.setItem('thltw_member_profile', JSON.stringify(result.member))
    await load()
  } catch (error) { loginView(error.message) }
}

async function load() {
  app.innerHTML = '<div class="cart-loading">Dang tai gio hang...</div>'
  try {
    const [cart, products] = await Promise.all([api('/cart', { token: state.token }), api('/products')])
    state.cart = cart.data
    state.products = records(products)
    state.selected = new Set(state.cart.items.filter((item) => item.available).map((item) => item.id))
    render()
  } catch (error) {
    if (error.status === 401 || error.status === 403) {
      state.token = ''
      localStorage.removeItem('thltw_member_token')
      localStorage.removeItem('thltw_member_profile')
      loginView('Phien dang nhap khong con hieu luc. Vui long dang nhap lai.')
      return
    }
    app.innerHTML = `<main class="cart-wrap"><p class="cart-error">${esc(error.message)}</p></main>`
  }
}

function productCards() {
  return state.products.map((product) => {
    const price = product.sale_price || product.price
    return `<article class="cart-product"><div><b>${esc(product.name)}</b><small>${money(price)} / ${esc(product.unit || 'san pham')} · con ${Number(product.stock || 0)}</small></div><button class="add-product" data-add="${product.id}" ${Number(product.stock || 0) < 1 ? 'disabled' : ''}>Them vao gio</button></article>`
  }).join('')
}

function cartRows() {
  if (!state.cart.items.length) return '<div class="cart-empty"><strong>Gio hang dang trong</strong>Chon san pham ben duoi de them vao gio hang.</div>'
  return state.cart.items.map((item) => `
    <article class="cart-row">
      <input class="cart-check" type="checkbox" data-select="${item.id}" ${state.selected.has(item.id) && item.available ? 'checked' : ''} ${item.available ? '' : 'disabled'} aria-label="Chon ${esc(item.name)}">
      ${item.thumbnail_url ? `<img class="cart-thumb" src="${esc(item.thumbnail_url)}" alt="${esc(item.name)}">` : `<div class="cart-thumb cart-thumb-empty">${esc((item.name || 'V').slice(0, 1))}</div>`}
      <div><p class="cart-item-name">${esc(item.name)}</p><span class="cart-item-code">Ma: ${esc(item.sku || '-')}</span><div class="cart-item-price">${money(item.price)}</div>${item.available ? '' : '<small class="cart-error">San pham khong du ton kho</small>'}</div>
      <div class="cart-controls"><div class="qty-control"><button data-quantity="${item.id}" data-delta="-1" aria-label="Giam so luong">−</button><span>${item.quantity}</span><button data-quantity="${item.id}" data-delta="1" aria-label="Tang so luong" ${item.quantity >= item.stock ? 'disabled' : ''}>+</button></div><strong class="line-total">${money(item.subtotal)}</strong><button class="remove-item" data-remove="${item.id}">Xoa</button></div>
    </article>`).join('')
}

function render() {
  const selectedItems = state.cart.items.filter((item) => state.selected.has(item.id) && item.available)
  const subtotal = selectedItems.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0)
  const discount = Number(state.coupon?.discount_amount || 0)
  const shippingFee = selectedItems.length && subtotal < 500000 ? 30000 : 0
  const total = Math.max(0, subtotal - discount) + shippingFee
  const availableItems = state.cart.items.filter((item) => item.available)
  const allSelected = availableItems.length > 0 && availableItems.every((item) => state.selected.has(item.id))
  app.innerHTML = `
    <main class="cart-wrap">
      <header class="cart-header"><a class="cart-brand" href="/"><span class="cart-brand-mark">v</span> vuonnha.</a><div><span class="cart-muted">${esc(state.member?.full_name || 'Thanh vien')}</span> · <button class="remove-item" id="member-logout">Dang xuat</button></div></header>
      <section class="cart-hero"><h1>Gio hang cua ban</h1><p>Chon san pham va so luong truoc khi tiep tuc mua hang.</p></section>
      <section class="cart-columns">
        <div class="cart-panel"><div class="cart-panel-head"><h2>San pham trong gio (${state.cart.items.length})</h2><label class="select-all"><input id="select-all" type="checkbox" ${allSelected ? 'checked' : ''}> Chon tat ca</label></div>${cartRows()}</div>
        <aside class="cart-summary"><h2>Tam tinh</h2><div class="summary-line"><span>San pham da chon</span><b>${selectedItems.length}</b></div><div class="summary-line"><span>Tam tinh</span><b>${money(subtotal)}</b></div><form id="coupon-form" class="coupon-form"><input name="code" value="${esc(state.coupon?.code || '')}" placeholder="Nhap ma giam gia" aria-label="Ma giam gia" required><button type="submit">Ap dung</button></form><div class="summary-line"><span>Tien giam gia</span><b>−${money(discount)}</b></div><div class="summary-line"><span>Phi van chuyen</span><b>${shippingFee ? money(shippingFee) : 'Mien phi'}</b></div><div class="summary-line summary-total"><span>Tong cong</span><b>${money(total)}</b></div><button class="cart-checkout" disabled title="Checkout se duoc them o giai doan tiep theo">Tiep tuc thanh toan</button><a class="continue-shopping" href="#product-list">Tiep tuc mua sam</a></aside>
      </section>
      <section id="product-list" class="cart-panel" style="margin-top:20px"><div class="cart-panel-head"><h2>Chon them san pham</h2><span class="cart-muted">${state.products.length} san pham</span></div><div>${productCards() || '<div class="cart-empty">Chua co san pham.</div>'}</div></section>
    </main>`

  document.querySelector('#member-logout').addEventListener('click', logout)
  document.querySelector('#coupon-form').addEventListener('submit', applyCoupon)
  document.querySelector('#select-all').addEventListener('change', (event) => {
    state.selected = event.currentTarget.checked ? new Set(availableItems.map((item) => item.id)) : new Set()
    state.coupon = null
    render()
  })
  app.querySelectorAll('[data-select]').forEach((checkbox) => checkbox.addEventListener('change', () => {
    const id = Number(checkbox.dataset.select)
    checkbox.checked ? state.selected.add(id) : state.selected.delete(id)
    state.coupon = null
    render()
  }))
  app.querySelectorAll('[data-add]').forEach((button) => button.addEventListener('click', () => add(Number(button.dataset.add))))
  app.querySelectorAll('[data-quantity]').forEach((button) => button.addEventListener('click', () => changeQuantity(Number(button.dataset.quantity), Number(button.dataset.delta))))
  app.querySelectorAll('[data-remove]').forEach((button) => button.addEventListener('click', () => remove(Number(button.dataset.remove))))
}

async function add(productId) {
  try {
    const result = await api('/cart/items', { method: 'POST', token: state.token, body: { product_id: productId, quantity: 1 } })
    state.cart = result.data
    state.coupon = null
    const item = state.cart.items.find((row) => row.product_id === productId)
    if (item) state.selected.add(item.id)
    render()
    toast('Da them san pham vao gio.')
  } catch (error) { toast(error.message) }
}

async function changeQuantity(itemId, delta) {
  const item = state.cart.items.find((row) => row.id === itemId)
  const quantity = Number(item.quantity) + delta
  if (quantity < 1) return
  try {
    const result = await api(`/cart/items/${itemId}`, { method: 'PUT', token: state.token, body: { quantity } })
    state.cart = result.data
    state.coupon = null
    render()
  } catch (error) { toast(error.message) }
}

async function remove(itemId) {
  try {
    const result = await api(`/cart/items/${itemId}`, { method: 'DELETE', token: state.token })
    state.cart = result.data
    state.selected.delete(itemId)
    state.coupon = null
    render()
  } catch (error) { toast(error.message) }
}

async function applyCoupon(event) {
  event.preventDefault()
  const itemIds = state.cart.items.filter((item) => state.selected.has(item.id) && item.available).map((item) => item.id)
  if (!itemIds.length) {
    toast('Hay chon san pham truoc khi ap dung ma.')
    return
  }
  const code = new FormData(event.currentTarget).get('code')
  try {
    const result = await api('/cart/coupon', { method: 'POST', token: state.token, body: { code, item_ids: itemIds } })
    state.coupon = result.data
    render()
    toast(result.message || 'Ap dung ma giam gia thanh cong.')
  } catch (error) { toast(error.message) }
}

async function logout() {
  try { await api('/auth/logout', { method: 'POST', token: state.token }) } catch {}
  localStorage.removeItem('thltw_member_token')
  localStorage.removeItem('thltw_member_profile')
  state.token = ''
  state.member = null
  loginView()
}

if (state.token) load()
else loginView()
