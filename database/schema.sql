CREATE DATABASE IF NOT EXISTS mortagel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mortagel_db;
CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE services (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(160) NOT NULL,
 description TEXT NULL,
 price DECIMAL(10,2) NULL,
 icon VARCHAR(20) DEFAULT '✦',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 service_id BIGINT UNSIGNED NOT NULL,
 details TEXT NOT NULL,
 deadline DATE NULL,
 attachment VARCHAR(255) NULL,
 status ENUM('new','review','working','customer_review','approved','delivered','cancelled') NOT NULL DEFAULT 'new',
 admin_note TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_orders_service FOREIGN KEY(service_id) REFERENCES services(id),
 INDEX idx_orders_status(status),
 INDEX idx_orders_user(user_id)
) ENGINE=InnoDB;
INSERT INTO services(name,description,icon,sort_order) VALUES
('التصميم الجرافيكي','بوسترات، فلاير، بروشور، بانرات، شهادات ودعوات.','✏️',1),
('الشعارات والهوية البصرية','تصميم شعار وهوية متكاملة وألوان وخطوط.','♢',2),
('الطباعة والدعاية الخارجية','كروت شخصية ومطبوعات واستيكرات وبنرات ويافطات.','🖨️',3),
('إدارة السوشيال ميديا','إعداد محتوى وتصميم منشورات وخطط نشر.','📱',4),
('المونتاج والفيديو','فيديوهات إعلانية وريلز ومقاطع تعريفية.','🎬',5),
('التصوير والتغطية الإعلامية','تصوير منتجات وفعاليات ومناسبات.','📸',6);
