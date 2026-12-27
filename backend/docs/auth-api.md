# API xác thực

Dùng `Accept: application/json` và `Content-Type: application/json`. Với API cần đăng nhập, gửi `Authorization: Bearer <token>`.

## Chuẩn bị

Bật MySQL, kiểm tra cấu hình `DB_DATABASE=maivanan_thltw` trong `.env`, sau đó chạy trong thư mục backend.

```sh
php artisan migrate:status
php artisan migrate
php artisan admin:create
php artisan serve
```

Lệnh admin:create hỏi thông tin và mật khẩu để tạo quản trị viên đầu tiên. Bảng users cũ được giữ nguyên. Tài khoản trong users chưa tự chuyển sang members hoặc admins. Quản trị viên cũ cần tạo tài khoản trong admins để dùng đăng nhập mới.

## Postman

Đăng ký `POST /api/auth/register` với JSON

```json
{
  "full_name": "Nguyễn Văn An",
  "email": "an@example.com",
  "password": "123456",
  "password_confirmation": "123456",
  "phone": "0123456789",
  "address": "Hà Nội"
}
```

Đăng nhập thành viên qua `POST /api/auth/login` với email và password. Dùng token trả về cho `GET /api/auth/me`, `PATCH /api/auth/me` (full_name, phone, address, avatar) và `POST /api/auth/logout`.

Đăng nhập quản trị qua `POST /api/admin/login` với username và password. Dùng token quản trị cho `GET /api/admin/me`, `POST /api/admin/logout`, `POST /api/admin/register` và CRUD categories, brands, products. Chỉ role admin được tạo quản trị viên. Body đăng ký gồm username, full_name, email, password, password_confirmation và role (admin, editor hoặc sale).

Trong Scripts > Post-response của request đăng nhập, lưu token vào biến môi trường

```javascript
const res = pm.response.json();
if (res.token) pm.environment.set("member_token", res.token);
```

Đổi member_token thành admin_token cho đăng nhập quản trị. Chọn Bearer Token với biến tương ứng.

## Đổi mật khẩu

1. Với token thành viên, gọi `POST /api/auth/password/otp` gửi `{"current_password":"123456"}`.
2. Nhận OTP qua email. Nếu `MAIL_MAILER=log`, xem thư trong `storage/logs/laravel.log`. Để gửi email thật, cấu hình SMTP trong `.env` và chạy `php artisan config:clear`.
3. Gọi `PUT /api/auth/password` với `{"otp":"123456","password":"newpass123","password_confirmation":"newpass123"}`, thay bằng OTP thực tế.
4. OTP hết hạn sau 10 phút. Đổi mật khẩu thành công sẽ thu hồi mọi token thành viên và cần đăng nhập lại.

Không đưa mật khẩu, OTP, token hoặc file .env lên Git. Mật khẩu trong ví dụ chỉ dùng khi thử cục bộ.
