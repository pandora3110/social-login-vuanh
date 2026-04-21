# Đồ án: Hệ thống Đăng nhập Mạng xã hội (Social Login)

### Thông tin sinh viên
- **Họ và tên:** Nguyễn Vũ Anh
- **Mã sinh viên:** 23810310237
- **Chuyên ngành:** Công nghệ thông tin

## 1. Giới thiệu
Dự án thực hiện chức năng đăng nhập qua cổng Google và Facebook sử dụng Laravel Socialite. Sau khi xác thực thành công, người dùng sẽ được điều hướng về trang Profile cá nhân hiển thị thông tin lấy từ API.

## 2. Các tính năng đã hoàn thành
- [x] Tích hợp đăng nhập Google.
- [x] Tích hợp đăng nhập Facebook (đã xử lý lỗi quyền Email).
- [x] Tự động lưu/cập nhật thông tin sinh viên vào Database.
- [x] Xử lý lỗi độ dài URL ảnh đại diện (đổi sang kiểu TEXT).
- [x] Giao diện Profile cá nhân sử dụng Bootstrap 5.

## 3. Hướng dẫn cài đặt
1. Clone dự án: `git clone <link-github-cua-anh>`
2. Cài đặt thư viện: `composer install`
3. Cấu hình `.env`: Copy từ `.env.example` và điền ID/Secret của Google/Facebook.
4. Chạy Migration: `php artisan migrate:fresh`
5. Khởi động: `php artisan serve`