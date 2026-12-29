import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections.menus; return <PageFrame title={title} description="Sap xep lien ket dieu huong cua website." action="Them menu"><AdminTable headers={headers} rows={[["Menu chinh", 'Header', '6', 'Dang hoat dong'], ['Menu chan trang', 'Footer', '4', 'Dang hoat dong']]} /></PageFrame> }
