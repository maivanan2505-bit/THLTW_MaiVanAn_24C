import { PageFrame, AdminTable } from '../../../components/admin/PageFrame'

export default function UsersPage() {
  return <PageFrame title="Khach hang" description="Danh sach tai khoan thanh vien cua cua hang."><AdminTable headers={['KHACH HANG', 'EMAIL', 'SO DIEN THOAI', 'DON HANG', 'TRANG THAI']} rows={[["Nguyen Minh Anh", 'minhanh@example.com', '0901234567', '8', 'Hoat dong'], ['Tran Bao Ngoc', 'baongoc@example.com', '0912345678', '3', 'Hoat dong']]} /></PageFrame>
}
