import { PageFrame } from '../../../../components/admin/PageFrame'

export default function CreateProductPage() {
  return <PageFrame title="Them san pham" description="Nhap thong tin co ban cho san pham moi."><form className="admin-form">{['Ten san pham', 'Slug', 'Ma SKU', 'Danh muc', 'Thuong hieu', 'Gia ban', 'Gia khuyen mai', 'So luong ton kho', 'Mo ta ngan', 'Duong dan hinh anh'].map((label) => <label key={label}>{label}<input placeholder={label} /></label>)}<button type="button" className="admin-button">Luu san pham</button></form></PageFrame>
}
