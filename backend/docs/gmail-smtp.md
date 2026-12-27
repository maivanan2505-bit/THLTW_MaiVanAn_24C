# Gửi OTP bằng Gmail

1. Bật xác minh 2 bước trong tài khoản Google.
2. Tạo mật khẩu ứng dụng tại https://myaccount.google.com/apppasswords . Xem hướng dẫn https://support.google.com/mail/answer/185833 .
3. Trong thư mục backend chạy

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\configure-gmail.ps1
```

Nhập Gmail gửi thư và mật khẩu ứng dụng khi được hỏi. Lệnh lưu vào .env tại máy, không đưa mật khẩu lên Git.

Sau đó khởi động lại Laravel bằng `php artisan serve`. Đăng ký thành viên bằng email nhận thư thật, đăng nhập rồi gọi `POST /api/auth/password/otp` với Bearer token và JSON `{"current_password":"mat-khau-hien-tai"}`. Kiểm tra hộp thư và thư rác.

Nếu Google không cho tạo mật khẩu ứng dụng, kiểm tra chính sách tài khoản với quản trị viên hoặc dùng nhà cung cấp SMTP khác.