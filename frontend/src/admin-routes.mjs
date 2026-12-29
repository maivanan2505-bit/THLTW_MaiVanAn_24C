const paths = [
  '/admin', '/admin/login', '/admin/products', '/admin/products/create',
  '/admin/products/1/edit', '/admin/products/5/edit', '/admin/categories',
  '/admin/brands', '/admin/users', '/admin/orders', '/admin/orders/1',
  '/admin/orders/3', '/admin/promotions', '/admin/post-categories',
  '/admin/posts', '/admin/pages', '/admin/menus', '/admin/banners',
  '/admin/contacts', '/admin/settings', '/admin/stock',
]

export const routes = new Set(paths)
export const isAdminRoute = (path) => routes.has(path) || /^\/admin\/(products\/[^/]+\/edit|orders\/[^/]+)$/.test(path)
