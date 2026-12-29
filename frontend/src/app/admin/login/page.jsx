import { PageFrame } from '../../../components/admin/PageFrame'

export default function AdminLoginPage() {
  return <PageFrame title="Dang nhap quan tri" description="Dang nhap de tiep tuc quan ly cua hang."><form className="admin-form"><label>Ten dang nhap<input name="username" autoComplete="username" placeholder="Nhap ten dang nhap" /></label><label>Mat khau<input name="password" type="password" autoComplete="current-password" placeholder="Nhap mat khau" /></label><button className="admin-button" type="button">Dang nhap</button></form></PageFrame>
}
