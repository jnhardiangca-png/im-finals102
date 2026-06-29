<?php
require_once __DIR__ . '/../config.php';

// Add unique index if it doesn't exist
$res = mysqli_query($conn, "SHOW INDEX FROM products WHERE Key_name = 'product_name_unique'");
if (mysqli_num_rows($res) === 0) {
    $q = "ALTER TABLE products ADD UNIQUE KEY product_name_unique (product_name)";
    if (mysqli_query($conn, $q)) {
        echo "Unique index added.\n";
    } else {
        echo "Failed to add unique index: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "Unique index already exists.\n";
}
