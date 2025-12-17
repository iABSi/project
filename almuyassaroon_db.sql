-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS almuyassaroon_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE almuyassaroon_db;

-- جدول المستخدمين 
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    national_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(50) NOT NULL,  
    user_type ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول الحملات
CREATE TABLE campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    license_number VARCHAR(50) NOT NULL,
    location VARCHAR(150) NOT NULL,
    contact_phone VARCHAR(15) NOT NULL,  -- ✅ تم التصحيح هنا
    services TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول الحجوزات
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    campaign_id INT NOT NULL,
    permit_number VARCHAR(50) NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_campaign (user_id, campaign_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول البلاغات
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    report_type ENUM('health', 'security', 'logistics', 'other') NOT NULL,
    description TEXT NOT NULL,
    status ENUM('new', 'in_progress', 'resolved') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ✅ بيانات تجريبية
INSERT INTO users (national_id, full_name, phone, password, user_type) VALUES
('1012345678', 'خالد عبدالله السعدي', '0501234567', '123456', 'user'),
('1087654321', 'ليلى محمد العمري', '0559876543', '123456', 'user'),
('1000000001', 'مسؤول النظام', '0550000000', 'admin123', 'admin');

INSERT INTO campaigns (name, license_number, location, contact_phone, services, price) VALUES
('حملة الفيصل المميزة', 'HJ-1446-5521', 'مكة - فندق أبراج البيت', '0551112233', "سكن فندقي 5 نجوم\nوجبات فاخرة\nمواصلات خاصة للمشاعر\nفريق طبي مصاحب", 5200.00),
('حملة النور الاقتصادية', 'HJ-1446-3398', 'مكة - حي الجموم', '0554445566', "سكن فندقي 3 نجوم\nوجبات أساسية\nمواصلات جماعية", 2800.00);