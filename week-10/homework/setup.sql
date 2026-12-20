
-- Homework 10: Contact Manager
-- Create database
CREATE DATABASE IF NOT EXISTS contact_manager
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE contact_manager;

-- Create contacts table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(20),
    group_name VARCHAR(50) DEFAULT 'General',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample contacts
INSERT INTO contacts (name, email, phone, group_name, notes)
VALUES
('Nguyen Van An', 'an.nguyen@example.com', '0901234567', 'Family', 'Family contact'),
('Tran Thi Binh', 'binh.tran@example.com', '0912345678', 'Friends', 'University friend'),
('Le Minh Cuong', 'cuong.le@example.com', '0923456789', 'Work', 'Office colleague'),
('Pham Thu Dung', 'dung.pham@example.com', '0934567890', 'General', 'Personal contact'),
('Hoang Gia Huy', 'huy.hoang@example.com', '0945678901', 'Other', 'Project partner');
