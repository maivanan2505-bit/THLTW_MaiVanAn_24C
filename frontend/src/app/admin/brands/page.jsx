import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'

export default function BrandsPage() {
  return <PageFrame title="Thuong hieu" description="Quan ly thuong hieu va nha cung cap." action="Them thuong hieu"><div className="admin-panel"><form className="admin-form"><label>Ten thuong hieu<input placeholder="Nhap ten thuong hieu" /></label><label>Slug<input placeholder="ten-thuong-hieu" /></label><button type="button" className="admin-button">Luu thuong hieu</button></form></div><AdminTable headers={['TEN THUONG HIEU', 'SLUG', 'SO SAN PHAM', 'TRANG THAI']} rows={[["Vuon Nha", 'vuon-nha', '18', 'Dang hoat dong'], ['Farm Fresh', 'farm-fresh', '24', 'Dang hoat dong']]} /></PageFrame>
}
