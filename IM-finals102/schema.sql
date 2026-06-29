CREATE DATABASE IF NOT EXISTS nesh_beauty_db;
USE nesh_beauty_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100) NOT NULL UNIQUE,
    contact_person VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    supplier_id INT NOT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Ensure uniqueness of product name per supplier to prevent duplicates
ALTER TABLE products ADD UNIQUE KEY product_name_unique (product_name);

INSERT IGNORE INTO users (username, password_hash, full_name, role) VALUES
('admin', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Nesh Admin', 'admin'),
('staff1', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Mia Santos', 'staff'),
('staff2', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Rey Cruz', 'staff'),
('staff3', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Ana Lim', 'staff'),
('staff4', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Jessa Dela Cruz', 'staff'),
('staff5', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Luis Gomez', 'staff'),
('staff6', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Joyce Rivera', 'staff'),
('staff7', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Carlo Mendez', 'staff'),
('staff8', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Tina Ferrer', 'staff'),
('staff9', '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e', 'Mark Aquino', 'staff');

INSERT IGNORE INTO suppliers (supplier_name, contact_person, phone, address) VALUES
('Glow Labs', 'Rina Gomez', '09170000001', 'Cebu City'),
('Beauty Union', 'Benedict Reyes', '09170000002', 'Mandaue City'),
('Luxe Imports', 'Cecilia Tan', '09170000003', 'Lapu-Lapu City'),
('Pure Skin Co.', 'Dylan Navarro', '09170000004', 'Tagbilaran'),
('Velvet Supply', 'Mara Flores', '09170000005', 'Bacolod'),
('Natural Bloom', 'Sofia Cruz', '09170000006', 'Iloilo City'),
('Salon Essentials', 'Noel Torres', '09170000007', 'Cagayan de Oro'),
('Dawn Cosmetics', 'Paula Mendoza', '09170000008', 'Davao City'),
('Style Makers', 'Kiko Santos', '09170000009', 'General Santos'),
('Fresh Glow', 'Liza Buenaventura', '09170000010', 'Baguio City');

INSERT IGNORE INTO products (product_name, category, price, stock_quantity, supplier_id, created_by) VALUES
('Glow Serum', 'Skincare', 450.00, 30, 1, 2),
('Rose Toner', 'Skincare', 220.00, 40, 2, 3),
('Matte Lipstick', 'Makeup', 180.00, 25, 3, 4),
('Hydrating Mask', 'Skincare', 300.00, 18, 4, 5),
('Body Lotion', 'Body Care', 160.00, 50, 5, 6),
('Hair Serum', 'Hair Care', 280.00, 22, 6, 7),
('Compact Powder', 'Makeup', 240.00, 35, 7, 8),
('Shampoo Bar', 'Hair Care', 140.00, 28, 8, 9),
('Nail Polish', 'Nail Care', 120.00, 42, 9, 10),
('Face Cleanser', 'Skincare', 200.00, 33, 10, 2);
