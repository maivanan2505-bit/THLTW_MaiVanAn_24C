# Vườn Nhà — hệ thống quản lý cửa hàng trái cây

Ứng dụng môn học **Thực hành lập trình web** gồm API Laravel, giao diện quản trị độc lập và tài liệu thiết kế. Backend hiện hỗ trợ API công khai cho danh mục, thương hiệu, sản phẩm; xác thực thành viên; cùng quản lý danh mục, thương hiệu và sản phẩm dành cho quản trị viên.

## Thành phần

| Thư mục | Nội dung |
| --- | --- |
| `backend/` | Laravel 12, PHP 8.2+, API REST, Sanctum, migrations và seeders. |
| `frontend/` | Giao diện quản trị JavaScript, CSS và máy chủ Node.js tĩnh. |
| `docs/` | Yêu cầu chức năng và thiết kế cơ sở dữ liệu. |

Giao diện quản trị kết nối tới API backend. Mặc định giao diện ở `http://127.0.0.1:5173`, API ở `http://127.0.0.1:8000/api`.

## Yêu cầu môi trường

- PHP 8.2 trở lên và Composer.
- MySQL, với database mặc định `maivanan_thltw`.
- Node.js (ES modules; nên dùng bản LTS hiện hành) và npm.

## Cài đặt lần đầu

### 1. Cài backend

```powershell
cd backend
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Mở `backend/.env`, đặt `DB_DATABASE`, `DB_USERNAME` và `DB_PASSWORD` phù hợp với MySQL đang chạy. Sau đó tạo bảng và dữ liệu mẫu:

```powershell
php artisan migrate --seed
```

Tạo tài khoản quản trị đầu tiên bằng lệnh tương tác:

```powershell
php artisan admin:create
```

### 2. Cài giao diện quản trị

Mở terminal mới tại thư mục gốc dự án:

```powershell
cd frontend
npm install
```

## Chạy ứng dụng

Mở hai terminal tại thư mục gốc repo.

Terminal 1 — API Laravel:

```powershell
cd backend
php artisan serve
```

Terminal 2 — giao diện quản trị:

```powershell
cd frontend
npm run dev
```

Truy cập `http://127.0.0.1:5173` và đăng nhập bằng tài khoản đã tạo qua `admin:create`. Máy chủ giao diện đọc biến `PORT` (mặc định `5173`). Để đổi địa chỉ API, sửa `window.__THLTW_API_URL__` trong `frontend/index.html`.

## API hiện có

- **Công khai:** `GET /api/categories`, `GET /api/categories/{slug}`, `GET /api/brands`, `GET /api/products`.
- **Thành viên:** đăng ký/đăng nhập/đăng xuất, hồ sơ và đổi mật khẩu xác thực OTP dưới `/api/auth`.
- **Quản trị:** đăng nhập dưới `/api/admin/login`; các API quản lý danh mục, thương hiệu, sản phẩm hỗ trợ tạo, xem, cập nhật, xóa mềm, xem thùng rác, khôi phục và xóa vĩnh viễn.
- Các API cần đăng nhập dùng token Bearer do Laravel Sanctum cấp. Đăng nhập có giới hạn tần suất.

Chi tiết request, xác thực và luồng OTP xem tại [`backend/docs/auth-api.md`](backend/docs/auth-api.md). Tài liệu email SMTP ở [`backend/docs/gmail-smtp.md`](backend/docs/gmail-smtp.md).

API giỏ hàng cho thành viên và cách kiểm tra xem tại `docs/gio-hang.md`.

## Cấu trúc mã nguồn đáng chú ý

- `backend/routes/api.php`: khai báo endpoint API.
- `backend/app/Http/Controllers/Api/`: controller API công khai và quản trị.
- `backend/app/Http/Requests/`, `backend/app/Http/Resources/`: kiểm tra đầu vào và định dạng JSON.
- `backend/app/Models/`: model Eloquent.
- `backend/database/migrations/`, `seeders/`, `factories/`: schema và dữ liệu mẫu.
- `frontend/src/main.js`, `frontend/src/services/api.js`, `frontend/src/style.css`: ứng dụng quản trị, lớp gọi API và giao diện.
- `docs/requirements.md`: phạm vi chức năng theo đề cương; một số mục trong tài liệu là kế hoạch, chưa phải chức năng đã triển khai.
- `docs/database-design.md`: thiết kế database.

## Build và kiểm tra

Build tài nguyên Vite của Laravel (nếu cần):

```powershell
cd backend
npm install
npm run build
```

Kiểm tra cú pháp/build frontend quản trị:

```powershell
cd frontend
npm run build
```

Chạy bộ test Laravel:

```powershell
cd backend
php artisan test
```

## Ghi chú cấu hình

- Không commit `.env`, mật khẩu, mã OTP hay token truy cập.
- Email đổi mật khẩu cần SMTP hoạt động; có thể cấu hình `MAIL_*` trong `backend/.env`. Khi dùng `MAIL_MAILER=log`, kiểm tra thư thử trong `backend/storage/logs/laravel.log`.
- Giao diện quản trị hiện lưu token trong `localStorage` của trình duyệt.
- `docs/requirements.md` mô tả phạm vi tổng thể; hãy đối chiếu API và giao diện hiện tại trước khi dựa vào một tính năng.
