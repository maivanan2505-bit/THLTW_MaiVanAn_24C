import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections.contacts; return <PageFrame title={title} description="Theo doi phan hoi va yeu cau tu khach hang."><AdminTable headers={headers} rows={[["Le Hoang Nam", 'nam@example.com', 'Hoi ve don hang', '29/12/2026', 'Chua xu ly']]} /></PageFrame> }
