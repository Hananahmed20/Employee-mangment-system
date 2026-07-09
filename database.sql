--   # ملف استيراد قاعدة البيانات
-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS employee_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE employee_management;

-- إنشاء جدول الموظفين
CREATE TABLE IF NOT EXISTS employees (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    department VARCHAR(50) NOT NULL,
    salary DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدراج بعض البيانات الافتراضية
INSERT INTO employees (name, email, phone, department, salary) VALUES
('أحمد محمد', 'ahmed@example.com', '0512345678', 'تكنولوجيا المعلومات', 5000.00),
('فاطمة عبدالله', 'fatima@example.com', '0598765432', 'المالية', 6000.00),
('خالد سعيد', 'khaled@example.com', '0555555555', 'المبيعات', 4500.00),
('سارة علي', 'sara@example.com', '0544444444', 'التسويق', 5500.00),
('محمد حسن', 'mohamed@example.com', '0533333333', 'الدعم الفني', 4800.00);