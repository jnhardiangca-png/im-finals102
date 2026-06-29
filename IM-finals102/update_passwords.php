<?php
require_once __DIR__ . '/config.php';

$mapping = [
    'admin' => 'password1',
    'staff1' => 'password2',
    'staff2' => 'password3',
    'staff3' => 'password4',
    'staff4' => 'password5',
    'staff5' => 'password6',
    'staff6' => 'password7',
    'staff7' => 'password8',
    'staff8' => 'password9',
    'staff9' => 'password10',
];

foreach ($mapping as $username => $plain) {
    $hash = password_hash($plain, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, 'UPDATE users SET password_hash = ? WHERE username = ?');
    mysqli_stmt_bind_param($stmt, 'ss', $hash, $username);
    if (mysqli_stmt_execute($stmt)) {
        echo "Updated $username\n";
    } else {
        echo "Failed $username\n";
    }
}

echo "Done\n";
