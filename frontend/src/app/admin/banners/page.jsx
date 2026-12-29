import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections.banners; return <PageFrame title={title} description="Quan ly banner hien thi tren cua hang." action="Them banner"><AdminTable headers={headers} rows={[["Mua trai cay tuoi moi ngay", 'Trang chu', '01/12/2026', '31/12/2026', 'Dang hien thi']]} /></PageFrame> }
