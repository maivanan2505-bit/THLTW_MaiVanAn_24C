import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections.pages; return <PageFrame title={title} description="Quan ly cac trang gioi thieu va chinh sach." action="Them trang"><AdminTable headers={headers} rows={[["Gioi thieu", 'gioi-thieu', '28/12/2026', 'Dang hien thi'], ['Chinh sach giao hang', 'chinh-sach-giao-hang', '27/12/2026', 'Dang hien thi']]} /></PageFrame> }
