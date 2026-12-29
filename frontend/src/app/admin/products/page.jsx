import Link from 'next/link'
import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'

export default function ProductsPage() {
  return <PageFrame title="San pham" description="Tim kiem va quan ly san pham cua cua hang." action="Them san pham"><AdminTable headers={['TEN SAN PHAM', 'SKU', 'DANH MUC', 'GIA BAN', 'TON KHO', 'TRANG THAI', '']} rows={[
    ['Tao xanh New Zealand', 'TAO-NZ-001', 'Tao', '189.000 d', '42', 'Dang ban', <Link key="edit" href="/admin/products/1/edit">Sua</Link>],
    ['Cam vang Ai Cap', 'CAM-AE-002', 'Cam', '95.000 d', '68', 'Dang ban', <Link key="edit" href="/admin/products/2/edit">Sua</Link>],
    ['Nho mau khong hat', 'NHO-US-003', 'Nho', '225.000 d', '25', 'Dang ban', <Link key="edit" href="/admin/products/3/edit">Sua</Link>],
  ]} /></PageFrame>
}
