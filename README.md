# Hệ thống đặt vé xe khách trực tuyến (PHP MVC)

# ĐỒ ÁN: XÂY DỰNG WEBSITE QUẢN LÝ VÀ ĐẶT VÉ XE KHÁCH
* **Sinh viên thực hiện: Nguyễn Thanh Duy Lâm
* **Mã số sinh viên: 170123121
* **Lớp: DX23TT9
* **Giảng viên hướng dẫn: ThS. Trầm Hoàng Nam
* **Thời gian thực hiện: 01/05/2026 - 16/05/2026

## 1) Yêu cầu môi trường
- PHP >= 8.0
- MySQL / MariaDB
- Apache (XAMPP)

## 2) Cấu hình nhanh
1. Đặt source vào thư mục: `c:/xampp/htdocs/lamdatvexe`
2. Tạo CSDL bằng file: `database/schema.sql`
   - Vào phpMyAdmin > SQL > paste toàn bộ file `schema.sql` để chạy.
3. Kiểm tra cấu hình DB trong `config/config.php`:
   - db host/port/dbname/user/password
   - `base_url` mặc định: `http://localhost/lamdatvexe`

## 3) Chạy ứng dụng
- Mở trình duyệt: `http://localhost/lamdatvexe`

## 4) Tài khoản admin mặc định
- Username: `admin`
- Password: `123456`

> Nếu bạn đã import database từ bản cũ và đăng nhập bị sai mật khẩu, chạy SQL sau để reset lại:

```sql
UPDATE admins
SET password = '$2y$10$etZo525b281zmm1HB0FIf./0UuMuFOJYCDhM8lL0rg9AKQc5PPiCi'
WHERE username = 'admin';
```

## 5) Chức năng đã có

### Người dùng
- Tìm tuyến theo điểm đi/điểm đến/ngày đi/loại xe
- Xem lịch trình, số ghế còn trống
- Chọn ghế trực quan theo sơ đồ xe (ghế đã đặt bị khóa)
- Đặt vé với thông tin khách hàng
- Vé tạo ở trạng thái `pending`
- Tra cứu lịch sử vé theo số điện thoại

### Quản trị
- Đăng nhập trang admin riêng
- CRUD tuyến xe
- CRUD chuyến xe
- CRUD lịch trình
- Quản lý vé: cập nhật trạng thái vé + thanh toán
- Dashboard thống kê doanh thu dạng tổng quan + biểu đồ + báo cáo bảng

## 6) Ghi chú logic
- Ghế được khóa theo `schedule_id + travel_date + seat_number` (unique)
- Có transaction + lock khi đặt vé để tránh trùng ghế
- Doanh thu tính theo vé `confirmed`

## 7) Nhật ký phát triển chi tiết
Dự án được tập trung triển khai trong 3 tuần với các mốc thời gian cụ thể như sau:
- Giai đoạn 1 | 01/05 - 07/05 | Khảo sát nghiệp vụ đặt vé xe.
- Giai đoạn 2 | 08/05 - 12/05 | Xây dựng Frontend cho người dùng. Phát triển logic tìm chuyến và sơ đồ chọn ghế Real-time
- Giai đoạn 3 | 13/05 - 15/05 | Xây dựng hệ thống Admin (Quản lý tuyến, lịch trình)
- Giai đoạn 4 | 15/05 - 17/05 | Kiểm thử cuối , tối ưu hóa SQL Transaction và hoàn thiện tài liệu hướng dẫn