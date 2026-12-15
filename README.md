# Maivanan THLTW

Dự án Laravel cho cửa hàng trái cây, được chia thành backend, frontend và tài liệu.

## Cấu trúc

- `backend/`: ứng dụng Laravel 12, API, migrations, factories và seeders.
- `frontend/`: tài liệu/vị trí dự kiến cho ứng dụng giao diện riêng.
- `docs/`: yêu cầu chức năng và thiết kế database.

## Chạy backend

```powershell
cd backend
php artisan serve
```

Backend dùng MySQL. Sao chép `backend/.env.example` thành `backend/.env`, cấu hình kết nối local, sau đó chạy `php artisan migrate --seed`.

Trang demo quản trị để xem dữ liệu đang được phục vụ bằng Blade tại `/` hoặc `/admin-demo`. Trang gọi các API công khai và chỉ đọc dữ liệu. Frontend Laravel mặc định nằm trong `backend/resources/`; chạy Vite bằng `npm run dev` trong `backend/` nếu cần biên dịch tài nguyên.
