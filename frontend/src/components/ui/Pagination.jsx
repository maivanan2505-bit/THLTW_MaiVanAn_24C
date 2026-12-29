export default function Pagination({ page = 1, pages = 1 }) {
  return <nav aria-label="Phan trang" className="admin-panel" style={{ display: 'flex', gap: 12, alignItems: 'center' }}><button type="button" disabled={page <= 1}>Truoc</button><span>Trang {page} / {pages}</span><button type="button" disabled={page >= pages}>Sau</button></nav>
}
