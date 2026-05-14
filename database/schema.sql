CREATE DATABASE IF NOT EXISTS bus_booking_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bus_booking_mvc;

DROP TABLE IF EXISTS ticket_seats;
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS trips;
DROP TABLE IF EXISTS routes;
DROP TABLE IF EXISTS bus_types;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bus_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    seat_count INT NOT NULL
);

CREATE TABLE routes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    origin VARCHAR(150) NOT NULL,
    destination VARCHAR(150) NOT NULL,
    distance_km DECIMAL(10,2) DEFAULT 0,
    base_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_id INT NOT NULL,
    bus_type_id INT NOT NULL,
    trip_code VARCHAR(50) NOT NULL UNIQUE,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_trips_route FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE,
    CONSTRAINT fk_trips_bus_type FOREIGN KEY (bus_type_id) REFERENCES bus_types(id) ON DELETE RESTRICT
);

CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_schedules_trip FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
);

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(50) NOT NULL UNIQUE,
    schedule_id INT NOT NULL,
    travel_date DATE NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NULL,
    note TEXT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
    payment_status ENUM('unpaid','paid') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_tickets_schedule FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE RESTRICT,
    INDEX idx_tickets_phone (phone),
    INDEX idx_tickets_travel_date (travel_date)
);

CREATE TABLE ticket_seats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    schedule_id INT NOT NULL,
    travel_date DATE NOT NULL,
    seat_number INT NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ticket_seats_ticket FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    UNIQUE KEY uniq_seat_booking (schedule_id, travel_date, seat_number)
);

INSERT INTO admins(username, password, full_name)
VALUES ('admin', '$2y$10$etZo525b281zmm1HB0FIf./0UuMuFOJYCDhM8lL0rg9AKQc5PPiCi', 'System Admin');

INSERT INTO bus_types(name, seat_count) VALUES
('Xe 4 chỗ', 4),
('Xe 7 chỗ', 7),
('Xe 9 chỗ', 9),
('Xe 16 chỗ', 16),
('Xe 24 chỗ', 24),
('Xe 30 chỗ', 30),
('Xe 45 chỗ', 45);

INSERT INTO routes(origin, destination, distance_km, base_price) VALUES
('TP.HCM', 'Vũng Tàu', 96, 120000),
('TP.HCM', 'Đà Lạt', 300, 280000),
('Hà Nội', 'Hạ Long', 155, 180000),
('Đà Nẵng', 'Huế', 95, 130000);

INSERT INTO trips(route_id, bus_type_id, trip_code, note) VALUES
(1, 4, 'HCMVT-16A', 'Chuyến sáng'),
(1, 5, 'HCMVT-24B', 'Chuyến chiều'),
(2, 7, 'HCMDL-45A', 'Giường ngồi cao cấp'),
(3, 6, 'HNHL-30A', 'Đi cao tốc'),
(4, 3, 'DNHUE-9A', 'Limousine');

INSERT INTO schedules(trip_id, departure_time, arrival_time, is_active) VALUES
(1, '06:30:00', '09:00:00', 1),
(1, '14:00:00', '16:30:00', 1),
(2, '08:30:00', '11:00:00', 1),
(3, '22:00:00', '05:30:00', 1),
(4, '07:00:00', '10:00:00', 1),
(5, '09:00:00', '11:00:00', 1);
