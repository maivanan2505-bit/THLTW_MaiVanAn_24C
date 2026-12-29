export function paginate(items, page = 1, perPage = 5) {
  const currentPage = Math.max(1, Number(page) || 1)
  const start = (currentPage - 1) * perPage
  return { items: items.slice(start, start + perPage), page: currentPage, perPage, total: items.length, pages: Math.max(1, Math.ceil(items.length / perPage)) }
}
