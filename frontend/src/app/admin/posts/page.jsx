import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections.posts; return <PageFrame title={title} description="Quan ly bai viet va noi dung tin tuc." action="Viet bai moi"><AdminTable headers={headers} rows={[["Cach chon trai cay tuoi", 'Kien thuc trai cay', 'Admin', '28/12/2026', 'Da dang']]} /></PageFrame> }
