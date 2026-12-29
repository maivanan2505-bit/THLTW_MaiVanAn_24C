import Link from 'next/link'
import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'

export default function OrdersPage() {
  return <PageFrame title="Don hang" description="Theo doi va cap nhat trang thai don hang."><AdminTable headers={['MA DON', 'KHACH HANG', 'NGAY DAT', 'TONG TIEN', 'TRANG THAI', '']} rows={[["DH-2026-0142", 'Nguyen Minh Anh', '29/12/2026', '1.250.000 d', 'Cho xac nhan', <Link key="detail" href="/admin/orders/3">Chi tiet</Link>], ['DH-2026-0141', 'Tran Bao Ngoc', '28/12/2026', '860.000 d', 'Dang giao', <Link key="detail" href="/admin/orders/2">Chi tiet</Link>]]} /></PageFrame>
}
