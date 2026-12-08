# Backend Laravel

Laravel 12 API dùng MySQL `maivanan_thltw`.

## Thư mục chính

- `app/Http/Controllers/Api/`: API công khai.
- `app/Http/Controllers/Api/Admin/`: API quản trị.
- `app/Http/Requests/Api/Admin/`: kiểm tra dữ liệu đầu vào cho thao tác quản trị.
- `app/Http/Resources/`: định dạng JSON trả về.
- `app/Models/`: model Eloquent.
- `database/migrations/`: cấu trúc database.
- `database/factories/`, `database/seeders/`: dữ liệu mẫu.
- `routes/api.php`: khai báo các API.

## Khởi chạy

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Cập nhật `DB_DATABASE`, `DB_USERNAME` và `DB_PASSWORD` trong `.env` theo MySQL trên máy trước khi chạy migration.
