import { PageFrame, AdminTable } from '../../../../components/admin/PageFrame'

export default async function OrderDetailPage({ params }) {
  const { id } = await params
  return <PageFrame title={`Don hang ${id}`} description="Thong tin nguoi nhan va cac san pham trong don."><div className="admin-stats"><article className="admin-card"><small>Khach hang</small><strong>Nguyen Minh Anh</strong><small>0901 234 567</small></article><article className="admin-card"><small>Dia chi giao hang</small><strong>Quan 1</strong><small>Thanh pho Ho Chi Minh</small></article><article className="admin-card"><small>Thanh toan</small><strong>COD</strong><small>Thanh toan khi nhan hang</small></article><article className="admin-card"><small>Trang thai</small><strong>Dang giao</strong><small>Ma don #{id}</small></article></div><AdminTable headers={['SAN PHAM', 'SO LUONG', 'DON GIA', 'THANH TIEN']} rows={[["Tao xanh New Zealand", '2', '189.000 d', '378.000 d'], ['Cam vang Ai Cap', '4', '95.000 d', '380.000 d']]} /></PageFrame>
}
