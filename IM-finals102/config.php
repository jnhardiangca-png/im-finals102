<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = '127.0.0.1';
$dbUser = 'root';
$dbPass = '';
$dbName = 'IM-finals102';

$conn = mysqli_connect($dbHost, $dbUser, $dbPass);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbName`");
$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if (!$conn) {
    die('Unable to connect to database: ' . mysqli_connect_error());
}

function initializeDatabase($conn)
{
    $queries = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS suppliers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            supplier_name VARCHAR(100) NOT NULL UNIQUE,
            contact_person VARCHAR(100) NOT NULL,
            phone VARCHAR(30) NOT NULL,
            address VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_name VARCHAR(150) NOT NULL UNIQUE,
            category VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock_quantity INT NOT NULL DEFAULT 0,
            supplier_id INT NOT NULL,
            created_by INT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
        )"
    ];

    foreach ($queries as $query) {
        mysqli_query($conn, $query);
    }

    $adminHash = password_hash('password123', PASSWORD_DEFAULT);
    $staffHash = password_hash('password123', PASSWORD_DEFAULT);

    $seedUsers = [
        ['admin', $adminHash, 'Nesh Admin', 'admin'],
        ['staff1', $staffHash, 'Mia Santos', 'staff'],
        ['staff2', $staffHash, 'Rey Cruz', 'staff'],
        ['staff3', $staffHash, 'Ana Lim', 'staff'],
        ['staff4', $staffHash, 'Jessa Dela Cruz', 'staff'],
        ['staff5', $staffHash, 'Luis Gomez', 'staff'],
        ['staff6', $staffHash, 'Joyce Rivera', 'staff'],
        ['staff7', $staffHash, 'Carlo Mendez', 'staff'],
        ['staff8', $staffHash, 'Tina Ferrer', 'staff'],
        ['staff9', $staffHash, 'Mark Aquino', 'staff'],
    ];

    foreach ($seedUsers as $user) {
        $stmt = mysqli_prepare($conn, 'INSERT IGNORE INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $user[0], $user[1], $user[2], $user[3]);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    $seedSuppliers = [
        ['Glow Labs', 'Rina Gomez', '09170000001', 'Cebu City'],
        ['Beauty Union', 'Benedict Reyes', '09170000002', 'Mandaue City'],
        ['Luxe Imports', 'Cecilia Tan', '09170000003', 'Lapu-Lapu City'],
        ['Pure Skin Co.', 'Dylan Navarro', '09170000004', 'Tagbilaran'],
        ['Velvet Supply', 'Mara Flores', '09170000005', 'Bacolod'],
        ['Natural Bloom', 'Sofia Cruz', '09170000006', 'Iloilo City'],
        ['Salon Essentials', 'Noel Torres', '09170000007', 'Cagayan de Oro'],
        ['Dawn Cosmetics', 'Paula Mendoza', '09170000008', 'Davao City'],
        ['Style Makers', 'Kiko Santos', '09170000009', 'General Santos'],
        ['Fresh Glow', 'Liza Buenaventura', '09170000010', 'Baguio City'],
    ];

    foreach ($seedSuppliers as $supplier) {
        $stmt = mysqli_prepare($conn, 'INSERT IGNORE INTO suppliers (supplier_name, contact_person, phone, address) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $supplier[0], $supplier[1], $supplier[2], $supplier[3]);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    $seedProducts = [
        ['Glow Serum', 'Skincare', 450.00, 30, 1, 2],
        ['Rose Toner', 'Skincare', 220.00, 40, 2, 3],
        ['Matte Lipstick', 'Makeup', 180.00, 25, 3, 4],
        ['Hydrating Mask', 'Skincare', 300.00, 18, 4, 5],
        ['Body Lotion', 'Body Care', 160.00, 50, 5, 6],
        ['Hair Serum', 'Hair Care', 280.00, 22, 6, 7],
        ['Compact Powder', 'Makeup', 240.00, 35, 7, 8],
        ['Shampoo Bar', 'Hair Care', 140.00, 28, 8, 9],
        ['Nail Polish', 'Nail Care', 120.00, 42, 9, 10],
        ['Face Cleanser', 'Skincare', 200.00, 33, 10, 2],
    ];

    foreach ($seedProducts as $product) {
        $stmt = mysqli_prepare($conn, 'INSERT IGNORE INTO products (product_name, category, price, stock_quantity, supplier_id, created_by) VALUES (?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssiiii', $product[0], $product[1], $product[2], $product[3], $product[4], $product[5]);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

initializeDatabase($conn);

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireRole($allowedRoles)
{
    requireLogin();
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        echo 'Access denied.';
        exit;
    }
}

function currentUser()
{
    global $conn;
    if (!isLoggedIn()) {
        return null;
    }

    $stmt = mysqli_prepare($conn, 'SELECT id, username, full_name, role FROM users WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>