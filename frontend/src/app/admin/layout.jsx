import Link from 'next/link'

const groups = [
  ['TONG QUAN', [['Tổng quan', '/admin']]],
  ['QUAN LY CUA HANG', [['Sản phẩm', '/admin/products'], ['Danh mục', '/admin/categories'], ['Thương hiệu', '/admin/brands'], ['Đơn hàng', '/admin/orders'], ['Khách hàng', '/admin/users'], ['Khuyến mãi', '/admin/promotions'], ['Kho hàng', '/admin/stock']]],
  ['NOI DUNG', [['Danh mục bài viết', '/admin/post-categories'], ['Bài viết', '/admin/posts'], ['Trang đơn', '/admin/pages'], ['Menu', '/admin/menus'], ['Banner', '/admin/banners']]],
  ['HE THONG', [['Liên hệ', '/admin/contacts'], ['Cài đặt', '/admin/settings']]],
]

export default function AdminLayout({ children }) {
  return <div className="admin-shell"><aside className="admin-side"><Link className="admin-logo" href="/admin">vuonnha. <small>ADMIN</small></Link>{groups.map(([title, links]) => <div key={title}><div className="admin-caption">{title}</div><nav className="admin-nav">{links.map(([label, href]) => <Link key={href} href={href}>{label}</Link>)}</nav></div>)}</aside><main className="admin-main"><header className="admin-top"><span>Trang quản trị / Bảng điều khiển</span><span>● Cửa hàng đang hoạt động</span></header>{children}</main></div>
}
