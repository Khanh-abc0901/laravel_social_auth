# Laravel Socialite Authentication Project

Họ tên: Nguyễn Văn A
Mã sinh viên: 20201234
Lớp: D18CNPM2

## 1. Mô tả chung
Dự án này thực hiện chức năng đăng nhập bằng tài khoản bên thứ ba (Google và Facebook) sử dụng Laravel Socialite. Hệ thống cho phép người dùng đăng nhập nhanh, tự động lưu thông tin vào database và hiển thị thông tin cá nhân.

## 2. Cách cài đặt

### Yêu cầu hệ thống
- PHP >= 8.1
- Composer
- MySQL (XAMPP)

### Các bước cài đặt
1. **Clone project hoặc giải nén source code.**
2. **Cài đặt dependencies:**
   ```bash
   composer install
   ```
3. **Cấu hình file .env:**
   - Sao chép file `.env.example` thành `.env` (nếu chưa có).
   - Cấu hình kết nối Database (DB_DATABASE=laravel_social_auth).
   - Thêm thông tin Client ID và Secret cho Google/Facebook (xem mục 3).
4. **Tạo Database:**
   - Tạo database tên `laravel_social_auth` trong MySQL.
5. **Chạy Migration:**
   ```bash
   php artisan migrate
   ```
6. **Chạy ứng dụng:**
   ```bash
   php artisan serve
   ```
   Truy cập tại: `http://localhost:8000`

## 3. Cách cấu hình Google & Facebook OAuth

### Google OAuth
1. Truy cập [Google Cloud Console](https://console.cloud.google.com/).
2. Tạo một Project mới.
3. Vào **APIs & Services > Credentials**.
4. Tạo **OAuth client ID** (chọn Web application).
5. Thêm **Authorized redirect URIs**: `http://localhost:8000/auth/google/callback`.
6. Copy `Client ID` và `Client Secret` vào file `.env`:
   ```env
   GOOGLE_CLIENT_ID=your_id
   GOOGLE_CLIENT_SECRET=your_secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   ```

### Facebook OAuth
1. Truy cập [Facebook Developers](https://developers.facebook.com/).
2. Tạo App mới (chọn Use Case là Authentication).
3. Thêm sản phẩm **Facebook Login for Business** hoặc **Facebook Login**.
4. Vào **Settings > Basic** để lấy `App ID` và `App Secret`.
5. Vào **Facebook Login > Settings**, thêm **Valid OAuth Redirect URIs**: `http://localhost:8000/auth/facebook/callback`.
6. Copy thông tin vào file `.env`:
   ```env
   FACEBOOK_CLIENT_ID=your_id
   FACEBOOK_CLIENT_SECRET=your_secret
   FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
   ```

## 4. Chức năng Demo
- **Đăng nhập Google:** Người dùng nhấn nút Google, đăng nhập và được chuyển hướng về Dashboard.
- **Đăng nhập Facebook:** Tương tự với Facebook.
- **Hiển thị thông tin:** Dashboard hiển thị Họ tên, Mã sinh viên (tự động tạo), Lớp và Avatar.
- **Đăng xuất:** Xóa session và quay lại trang login.
