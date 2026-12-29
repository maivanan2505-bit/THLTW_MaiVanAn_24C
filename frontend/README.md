# Giao diện quản trị

## Chạy ứng dụng

Mở hai terminal trong VS Code.

Terminal thứ nhất, từ thư mục backend:

```powershell
php artisan serve
```

Terminal thứ hai, từ thư mục frontend:

```powershell
npm install
npm run dev
```

Mở http://127.0.0.1:5173 . Đăng nhập bằng tài khoản admin trong bảng admins. Nếu chưa có tài khoản, chạy `php artisan admin:create` trong thư mục backend.

Giao diện hiện có tổng quan, quản lý danh mục, thương hiệu, sản phẩm, thùng rác, khôi phục và xóa vĩnh viễn. API mặc định ở http://127.0.0.1:8000/api. Nếu API chạy ở địa chỉ khác, sửa biến `window.__THLTW_API_URL__` trong `index.html`.

Giao diện gửi yêu cầu trực tiếp đến API Laravel và lưu token quản trị trong localStorage của trình duyệt.