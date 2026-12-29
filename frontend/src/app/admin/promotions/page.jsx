import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections.promotions; return <PageFrame title={title} description="Quan ly ma va chuong trinh khuyen mai."><AdminTable headers={headers} rows={[["Giam gia don hang moi", 'CHAOMUNG', '01/12 - 31/12', '38', 'Dang ap dung']]} /></PageFrame> }
