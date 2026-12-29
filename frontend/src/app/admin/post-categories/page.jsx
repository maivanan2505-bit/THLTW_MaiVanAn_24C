import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections['post-categories']; return <PageFrame title={title} description="Sap xep bai viet theo chu de." action="Them danh muc"><AdminTable headers={headers} rows={[["Kien thuc trai cay", 'kien-thuc-trai-cay', '8', 'Dang hoat dong']]} /></PageFrame> }
