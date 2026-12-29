import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'
import { adminSections } from '../../../data/admin'
export default function Page() { const [title, headers] = adminSections.stock; return <PageFrame title={title} description="Theo doi nhap, xuat va dieu chinh ton kho."><AdminTable headers={headers} rows={[["Tao xanh New Zealand", 'Nhap kho', '+20', '29/12/2026', 'Lo hang moi'], ['Nho mau khong hat', 'Xuat ban', '-3', '29/12/2026', 'Don DH-2026-0140']]} /></PageFrame> }
