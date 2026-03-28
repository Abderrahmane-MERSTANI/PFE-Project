CREATE DATABASE IF NOT EXISTS mesvols
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mesvols;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    last_login_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(80) NOT NULL,
    location VARCHAR(80) NOT NULL,
    notes TEXT NOT NULL,
    rating TINYINT NOT NULL DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_experiences_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS hotel_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    hotel_name VARCHAR(80) NOT NULL,
    city VARCHAR(80) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests TINYINT NOT NULL DEFAULT 1,
    room_type VARCHAR(30) NOT NULL,
    notes TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_hotel_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

DROP TABLE IF EXISTS flights;

CREATE TABLE flights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_no VARCHAR(10) NOT NULL,
    airline VARCHAR(50) NOT NULL,
    origin VARCHAR(80) NOT NULL,
    destination VARCHAR(80) NOT NULL,
    depart_date DATE NOT NULL,
    depart_time TIME NOT NULL,
    arrive_time TIME NOT NULL,
    duration_minutes INT NOT NULL,
    stops TINYINT NOT NULL DEFAULT 0,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO flights (flight_no, airline, origin, destination, depart_date, depart_time, arrive_time, duration_minutes, stops, price)
VALUES
('AL102', 'Emirates', 'Paris', 'Dubai', '2026-02-10', '08:00:00', '14:30:00', 390, 0, 750),
('AL208', 'Lufthansa', 'Paris', 'Berlin', '2026-02-10', '09:45:00', '12:15:00', 150, 0, 220),
('AL305', 'Air France', 'Paris', 'Rome', '2026-02-10', '11:10:00', '13:40:00', 150, 1, 180),
('AL414', 'Qatar Airways', 'Paris', 'Doha', '2026-02-10', '16:20:00', '23:10:00', 410, 0, 680),
('AL520', 'Emirates', 'Lyon', 'Dubai', '2026-02-11', '07:30:00', '15:20:00', 470, 1, 640),
('AL632', 'Lufthansa', 'Marseille', 'Munich', '2026-02-11', '10:15:00', '12:05:00', 110, 0, 160),
('AL705', 'Air France', 'Nice', 'London', '2026-02-12', '14:05:00', '15:40:00', 95, 0, 140),
('AL809', 'Qatar Airways', 'Paris', 'Bangkok', '2026-02-12', '20:25:00', '11:05:00', 760, 1, 980),
('AL915', 'Emirates', 'Paris', 'New York', '2026-02-13', '13:00:00', '18:55:00', 475, 0, 900),
('AL1020', 'Lufthansa', 'Paris', 'Madrid', '2026-02-13', '09:05:00', '11:25:00', 140, 0, 210),
('AL1140', 'Air France', 'Paris', 'Athens', '2026-02-14', '06:40:00', '10:20:00', 220, 1, 360),
('AL1255', 'Qatar Airways', 'Paris', 'Cape Town', '2026-02-14', '19:30:00', '09:30:00', 840, 2, 1150),
('AL130', 'Royal Air Maroc', 'Marrakech', 'Paris', '2026-01-25', '06:45:00', '10:15:00', 210, 0, 230),
('AL132', 'Transavia', 'Marrakech', 'Paris', '2026-01-25', '12:30:00', '16:10:00', 220, 0, 210),
('AL134', 'Ryanair', 'Marrakech', 'Paris', '2026-01-25', '17:20:00', '21:15:00', 235, 1, 180),
('AL140', 'Royal Air Maroc', 'Paris', 'Marrakech', '2026-01-25', '09:00:00', '12:30:00', 210, 0, 240),
('AL142', 'Transavia', 'Paris', 'Marrakech', '2026-01-25', '19:45:00', '23:25:00', 220, 0, 220);
