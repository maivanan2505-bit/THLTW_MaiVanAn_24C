import { PageFrame, AdminTable } from '../../components/admin/PageFrame'
import { adminStats, recentOrders } from '../../data/admin'

export default function DashboardPage() {
  return <PageFrame title="Tong quan cua hang" description="Theo doi nhanh tinh hinh kinh doanh hom nay."><div className="admin-stats">{adminStats.map((x) => <article className="admin-card" key={x.label}><small>{x.label}</small><strong>{x.value}</strong><small>{x.note}</small></article>)}</div><div className="admin-panel"><h2>Don hang gan day</h2><AdminTable headers={['MA DON', 'KHACH HANG', 'TONG TIEN', 'TRANG THAI']} rows={recentOrders.map((row) => [row[0], row[1], row[2], <span className="admin-status" key={row[0]}>{row[3]}</span>])} /></div></PageFrame>
}
