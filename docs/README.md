# Tài liệu dự án

## Cấu trúc

- `backend/`: Laravel 12, routes, controllers, cấu hình và migration.
- `frontend/`: chỗ dành cho ứng dụng giao diện riêng trong tương lai.
- `docs/`: tài liệu dự án.

## Chạy dự án

```powershell
cd backend
php artisan serve
```

SQLite được lưu tại `backend/database/database.sqlite`. Nếu cần tạo lại cấu trúc database, chạy `php artisan migrate` trong thư mục `backend/`.
