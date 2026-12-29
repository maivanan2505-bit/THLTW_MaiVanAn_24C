export const adminStats = [
  { label: 'Doanh thu hom nay', value: '8.450.000 d', note: 'So lieu demo' },
  { label: 'Don hang moi', value: '12', note: 'Can xu ly' },
  { label: 'San pham', value: '128', note: 'Dang kinh doanh' },
  { label: 'Khach hang', value: '356', note: 'Thanh vien' },
]

export const recentOrders = [
  ['DH-2026-0142', 'Nguyen Minh Anh', '1.250.000 d', 'Cho xac nhan'],
  ['DH-2026-0141', 'Tran Bao Ngoc', '860.000 d', 'Dang giao'],
  ['DH-2026-0140', 'Le Hoang Nam', '2.140.000 d', 'Hoan tat'],
]

export const adminSections = {
  products: ['San pham', ['Ten san pham', 'Ma SKU', 'Danh muc', 'Gia ban', 'Ton kho', 'Trang thai']],
  categories: ['Danh muc', ['Ten danh muc', 'Slug', 'Danh muc cha', 'So san pham', 'Trang thai']],
  brands: ['Thuong hieu', ['Ten thuong hieu', 'Slug', 'So san pham', 'Trang thai']],
  users: ['Khach hang', ['Khach hang', 'Email', 'So dien thoai', 'Don hang', 'Trang thai']],
  orders: ['Don hang', ['Ma don', 'Khach hang', 'Ngay dat', 'Tong tien', 'Trang thai']],
  promotions: ['Khuyen mai', ['Ten chuong trinh', 'Ma giam gia', 'Thoi gian', 'Luot dung', 'Trang thai']],
  'post-categories': ['Danh muc bai viet', ['Ten danh muc', 'Slug', 'So bai viet', 'Trang thai']],
  posts: ['Bai viet', ['Tieu de', 'Danh muc', 'Tac gia', 'Ngay dang', 'Trang thai']],
  pages: ['Trang don', ['Tieu de', 'Slug', 'Cap nhat luc', 'Trang thai']],
  menus: ['Menu', ['Ten menu', 'Vi tri', 'So lien ket', 'Trang thai']],
  banners: ['Banner', ['Tieu de', 'Vi tri', 'Bat dau', 'Ket thuc', 'Trang thai']],
  contacts: ['Lien he', ['Khach hang', 'Email', 'Chu de', 'Ngay gui', 'Trang thai']],
  settings: ['Cai dat cua hang', ['Ten cua hang', 'Email', 'So dien thoai', 'Dia chi']],
  stock: ['Lich su kho hang', ['San pham', 'Loai giao dich', 'So luong', 'Thoi gian', 'Ghi chu']],
}
