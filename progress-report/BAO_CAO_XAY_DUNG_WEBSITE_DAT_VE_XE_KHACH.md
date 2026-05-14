# BÁO CÁO XÂY DỰNG WEBSITE QUẢN LÝ VÀ ĐẶT VÉ XE KHÁCH

## 1. Thông tin đề tài

- **Tên đề tài:** Xây dựng website quản lý và đặt vé xe khách
- **Công nghệ sử dụng:** PHP thuần (MVC), MySQL/MariaDB, HTML/CSS/JS
- **Môi trường chạy:** Apache (XAMPP), PHP 8+, MySQL

---

## 2. Mục tiêu xây dựng hệ thống

Hệ thống được xây dựng nhằm số hóa quy trình đặt vé xe khách, giúp người dùng dễ dàng:

1. Tìm tuyến đường phù hợp.
2. Xem lịch trình và chọn ghế trực quan.
3. Đặt vé online và theo dõi trạng thái vé.

Đồng thời hỗ trợ nhà xe/quản trị viên:

1. Quản lý tuyến xe, chuyến xe, lịch trình.
2. Xử lý vé (xác nhận/hủy, cập nhật thanh toán).
3. Theo dõi doanh thu bằng biểu đồ và báo cáo bảng.

---

## 3. Phạm vi và mô tả chức năng

### 3.1. Chức năng dành cho người dùng

1. **Tìm chuyến xe**
   - Tìm theo điểm đi, điểm đến.
   - Chọn ngày đi.
   - Lọc theo loại xe.

2. **Xem lịch trình**
   - Hiển thị các lịch chạy theo tuyến/chuyến.
   - Hiển thị số ghế còn trống.

3. **Chọn ghế trực quan**
   - Ghế hiển thị dạng ô theo bố cục nhìn từ trên xuống (giống xe thật).
   - Ghế đã đặt sẽ bị mờ/khóa, không chọn được.

4. **Đặt vé theo luồng 3 bước**
   - **Bước 1:** Chọn ghế.
   - **Bước 2:** Chuyển sang trang xác nhận, điền thông tin khách hàng, hiển thị thông tin vé đã chọn.
   - **Bước 3:** Xác nhận đặt vé, chuyển sang trang cảm ơn và thông báo chờ nhà xe xác nhận.

5. **Tra cứu lịch sử vé**
   - Tra cứu bằng số điện thoại.
   - Hiển thị: tuyến đi, loại xe, ngày đi, mã vé, số ghế, số tiền, trạng thái vé, trạng thái thanh toán.

---

### 3.2. Chức năng dành cho quản trị viên

1. **Đăng nhập quản trị** bằng username/password.
2. **Quản lý tuyến xe (CRUD).**
3. **Quản lý chuyến xe (CRUD).**
4. **Quản lý lịch trình (CRUD).**
5. **Quản lý vé đặt**
   - Cập nhật trạng thái vé: `pending`, `confirmed`, `cancelled`.
   - Cập nhật trạng thái thanh toán: `unpaid`, `paid`.
6. **Thống kê doanh thu**
   - Tổng quan doanh thu.
   - Biểu đồ theo thời gian/tuyến.
   - Bảng báo cáo chi tiết.

---

## 4. Quy tắc nghiệp vụ

1. Hệ thống hỗ trợ các loại xe: **4, 7, 9, 16, 24, 30, 45 chỗ**.
2. Tuyến xe chỉ cần điểm đi và điểm đến (không bắt buộc ngày bắt đầu/kết thúc tuyến).
3. Vé mới tạo có mặc định:
   - `status = pending`
   - `payment_status = unpaid`
4. Ghế đã đặt không được phép đặt trùng.
5. Chống trùng ghế theo khóa duy nhất:
   - `schedule_id + travel_date + seat_number`
6. Doanh thu chuẩn dùng cho thống kê chính: vé `confirmed`.

---

## 5. Thiết kế kiến trúc hệ thống

### 5.1. Kiến trúc tổng quan

Hệ thống sử dụng mô hình **MVC**:

- **Model:** truy vấn và xử lý dữ liệu MySQL.
- **View:** giao diện người dùng + giao diện admin (đơn giản theo cấu trúc AdminLTE).
- **Controller:** xử lý request, validate dữ liệu, điều phối luồng nghiệp vụ.

Thành phần lõi:

- Router tự xây dựng: ánh xạ URL vào controller/action.
- Session: quản lý đăng nhập admin.
- Helper: tiện ích format, redirect, flash message, render layout ghế.

---

### 5.2. Luồng nghiệp vụ đặt vé (đang áp dụng)

1. Người dùng vào trang chọn ghế `/booking/{id}/seats`.
2. Nhấn “Xác nhận ghế & Tiếp tục” → `/booking/review`.
3. Trang review hiển thị:
   - Tuyến/chuyến/ngày/giờ
   - Ghế đã chọn
   - Giá/ghế và tổng tiền
   - Form thông tin khách hàng
4. Nhấn “Xác nhận đặt vé” → `/booking/confirm`.
5. Hệ thống tạo vé trạng thái `pending` và chuyển `/booking/success/{code}`.
6. Trang success hiển thị lời cảm ơn và thông báo “chờ nhà xe xác nhận”.

---

## 6. Thiết kế cơ sở dữ liệu MySQL

## 6.1. Danh sách bảng

1. `admins`
2. `bus_types`
3. `routes`
4. `trips`
5. `schedules`
6. `tickets`
7. `ticket_seats`

---

### 6.2. Chi tiết bảng và ý nghĩa

#### 6.2.1. Bảng `admins`

- Mục đích: lưu tài khoản quản trị.
- Trường chính:
  - `id` INT PK AI
  - `username` VARCHAR(100) UNIQUE
  - `password` VARCHAR(255) (bcrypt)
  - `full_name` VARCHAR(150)
  - `created_at` TIMESTAMP

#### 6.2.2. Bảng `bus_types`

- Mục đích: danh mục loại xe.
- Trường chính:
  - `id` INT PK AI
  - `name` VARCHAR(100)
  - `seat_count` INT

#### 6.2.3. Bảng `routes`

- Mục đích: quản lý tuyến đường.
- Trường chính:
  - `id` INT PK AI
  - `origin` VARCHAR(150)
  - `destination` VARCHAR(150)
  - `distance_km` DECIMAL(10,2)
  - `base_price` DECIMAL(12,2)
  - `created_at` TIMESTAMP

#### 6.2.4. Bảng `trips`

- Mục đích: quản lý chuyến thuộc tuyến và loại xe.
- Trường chính:
  - `id` INT PK AI
  - `route_id` INT FK → `routes.id`
  - `bus_type_id` INT FK → `bus_types.id`
  - `trip_code` VARCHAR(50) UNIQUE
  - `note` VARCHAR(255)
  - `created_at` TIMESTAMP

#### 6.2.5. Bảng `schedules`

- Mục đích: lịch chạy cụ thể theo giờ.
- Trường chính:
  - `id` INT PK AI
  - `trip_id` INT FK → `trips.id`
  - `departure_time` TIME
  - `arrival_time` TIME
  - `is_active` TINYINT(1)
  - `created_at` TIMESTAMP

#### 6.2.6. Bảng `tickets`

- Mục đích: lưu thông tin tổng quan mỗi đơn vé.
- Trường chính:
  - `id` INT PK AI
  - `booking_code` VARCHAR(50) UNIQUE
  - `schedule_id` INT FK → `schedules.id`
  - `travel_date` DATE
  - `customer_name` VARCHAR(150)
  - `phone` VARCHAR(20)
  - `email` VARCHAR(150)
  - `note` TEXT
  - `total_amount` DECIMAL(12,2)
  - `status` ENUM('pending','confirmed','cancelled')
  - `payment_status` ENUM('unpaid','paid')
  - `created_at`, `updated_at`
- Index:
  - `idx_tickets_phone(phone)`
  - `idx_tickets_travel_date(travel_date)`

#### 6.2.7. Bảng `ticket_seats`

- Mục đích: lưu từng ghế thuộc từng vé.
- Trường chính:
  - `id` INT PK AI
  - `ticket_id` INT FK → `tickets.id`
  - `schedule_id` INT
  - `travel_date` DATE
  - `seat_number` INT
  - `price` DECIMAL(12,2)
  - `created_at` TIMESTAMP
- Ràng buộc quan trọng:
  - `UNIQUE(schedule_id, travel_date, seat_number)`

---

### 6.3. Quan hệ giữa các bảng (mô tả ERD)

- `routes (1) --- (n) trips`
- `bus_types (1) --- (n) trips`
- `trips (1) --- (n) schedules`
- `schedules (1) --- (n) tickets`
- `tickets (1) --- (n) ticket_seats`

---

## 7. Thiết kế báo cáo thống kê doanh thu

### 7.1. Dashboard tổng quan

1. Tổng doanh thu vé đã xác nhận.
2. Tổng doanh thu đã thanh toán.
3. Tổng giá trị vé đang chờ xác nhận.
4. Số lượng vé theo từng trạng thái.

### 7.2. Biểu đồ

1. Biểu đồ doanh thu theo ngày.
2. Biểu đồ doanh thu theo tuyến.

### 7.3. Bảng báo cáo

1. Báo cáo doanh thu theo ngày/tháng.
2. Báo cáo top tuyến có doanh thu cao.
3. Báo cáo danh sách vé pending cần xử lý.

---

## 8. Truy vấn SQL mẫu cho báo cáo

### 8.1. Doanh thu theo ngày (vé đã xác nhận)

```sql
SELECT travel_date, COALESCE(SUM(total_amount), 0) AS total
FROM tickets
WHERE status = 'confirmed'
GROUP BY travel_date
ORDER BY travel_date ASC;
```

### 8.2. Doanh thu theo tuyến

```sql
SELECT CONCAT(r.origin, ' -> ', r.destination) AS route_name,
       COALESCE(SUM(t.total_amount), 0) AS total
FROM tickets t
JOIN schedules s ON s.id = t.schedule_id
JOIN trips tr ON tr.id = s.trip_id
JOIN routes r ON r.id = tr.route_id
WHERE t.status = 'confirmed'
GROUP BY r.id
ORDER BY total DESC;
```

### 8.3. Danh sách vé chờ xác nhận

```sql
SELECT booking_code, customer_name, phone, travel_date, total_amount, created_at
FROM tickets
WHERE status = 'pending'
ORDER BY created_at DESC;
```

### 8.4. Tỷ lệ thanh toán của vé đã xác nhận

```sql
SELECT payment_status,
       COUNT(*) AS total_tickets,
       COALESCE(SUM(total_amount), 0) AS total_amount
FROM tickets
WHERE status = 'confirmed'
GROUP BY payment_status;
```

---

## 9. Đánh giá và kết luận

Hệ thống đáp ứng đầy đủ yêu cầu cốt lõi của bài toán đặt vé xe khách trực tuyến:

1. Có phân tách rõ giữa người dùng và quản trị.
2. Luồng đặt vé rõ ràng, thân thiện và đúng nghiệp vụ thực tế.
3. Thiết kế dữ liệu chặt chẽ, tránh trùng ghế bằng ràng buộc unique.
4. Có khả năng mở rộng tốt cho các báo cáo thống kê sau này.

Định hướng mở rộng:

- Thanh toán online (VNPay/MoMo).
- Gửi email/SMS xác nhận tự động.
- Thêm module mã giảm giá, khuyến mãi.
- Xuất báo cáo PDF/Excel.

---

## 10. Phụ lục (tham khảo file triển khai)

- Cấu trúc và schema đã có trong dự án:
  - `database/schema.sql`
  - `app/Controllers/*`
  - `app/Models/*`
  - `app/Views/*`
  - `README.md`
