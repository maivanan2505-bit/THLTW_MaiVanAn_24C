# Maivanan THLTW

Dự án Laravel cho cửa hàng trái cây, được chia thành backend, frontend và tài liệu.

## Cấu trúc

- `backend/`: ứng dụng Laravel 12, API, migrations, factories và seeders.
- `frontend/`: vị trí dự kiến cho ứng dụng giao diện riêng; hiện mới có thư mục khung.
- `docs/`: yêu cầu chức năng và thiết kế database.

## Chạy backend

```powershell
cd backend
php artisan serve
```

Backend dùng MySQL. Sao chép `backend/.env.example` thành `backend/.env`, cấu hình kết nối local, sau đó chạy `php artisan migrate --seed`.

Frontend Laravel mặc định hiện vẫn ở `backend/resources/` và chạy Vite bằng `npm run dev` trong `backend/`.
