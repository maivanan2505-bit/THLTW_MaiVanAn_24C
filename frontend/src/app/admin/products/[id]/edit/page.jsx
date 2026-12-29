import { PageFrame } from '../../../../../components/admin/PageFrame'

export default async function EditProductPage({ params }) {
  const { id } = await params
  return <PageFrame title="Cap nhat san pham" description={`Chinh sua thong tin san pham ma ${id}.`}><form className="admin-form">{['Ten san pham', 'Slug', 'Ma SKU', 'Danh muc', 'Thuong hieu', 'Gia ban', 'Gia khuyen mai', 'So luong ton kho', 'Mo ta ngan', 'Duong dan hinh anh'].map((label) => <label key={label}>{label}<input placeholder={label} /></label>)}<button type="button" className="admin-button">Luu thay doi</button></form></PageFrame>
}
