-- ============================================================
-- 1. PUBLIC DATABASE
-- ============================================================
CREATE DATABASE IF NOT EXISTS eventhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventhub;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS events (
    id VARCHAR(100) PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    date DATE NOT NULL,
    location VARCHAR(150) NOT NULL,
    banner VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    event_id VARCHAR(100) NOT NULL,
    event_name VARCHAR(150) NOT NULL,
    event_date DATE NOT NULL,
    ticket_type ENUM('standard','premium','vip') NOT NULL,
    quantity INT NOT NULL,
    notes TEXT,
    status ENUM('Confirmed','Cancelled') DEFAULT 'Confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO events (id, name, date, location) VALUES
('summer-beats', 'Summer Beats Festival', '2026-07-15', 'Dhaka'),
('tech-summit', 'Tech Innovators Summit', '2026-08-02', 'Khulna'),
('art-expo', 'Art & Craft Expo', '2026-09-10', 'Chattogram'),
('food-carnival', 'Food Carnival', '2026-10-05', 'Dhaka'),
('marathon', 'City Marathon 2025', '2026-11-12', 'Rajshahi'),
('film-screening', 'Indie Film Screening', '2026-12-01', 'Dhaka');

-- ============================================================
-- 2. ADMIN DATABASE (separate)
-- ============================================================
CREATE DATABASE IF NOT EXISTS eventhub_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventhub_admin;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    admin_email VARCHAR(150) NOT NULL,
    action VARCHAR(100) NOT NULL,
    target VARCHAR(150) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: admin@eventhub.com / admin123
INSERT INTO admins (full_name, email, phone, password) VALUES
('Admin', 'admin@eventhub.com', '01700000000',
 '$2y$10$gGfeKdog2K4Di9p4nhdBR.21rcYox7xFHXJE3Oqou7YKt0poKXwJO');