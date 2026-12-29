import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'

export default function CategoriesPage() {
  return <PageFrame title="Danh muc" description="Phan loai san pham trong cua hang." action="Them danh muc"><div className="admin-panel"><form className="admin-form"><label>Ten danh muc<input placeholder="Vi du: Trai cay nhap khau" /></label><label>Slug<input placeholder="trai-cay-nhap-khau" /></label><button type="button" className="admin-button">Luu danh muc</button></form></div><AdminTable headers={['TEN DANH MUC', 'SLUG', 'DANH MUC CHA', 'SO SAN PHAM', 'TRANG THAI']} rows={[["Tao", 'tao', '—', '12', 'Dang hoat dong'], ['Cam', 'cam', '—', '8', 'Dang hoat dong'], ['Nho', 'nho', '—', '15', 'Dang hoat dong']]} /></PageFrame>
}
