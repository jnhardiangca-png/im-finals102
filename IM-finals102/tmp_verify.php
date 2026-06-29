<?php
$conn = mysqli_connect('127.0.0.1', 'root', '', 'IM-finals102');
if (!$conn) { die('conn fail: '.mysqli_connect_error()); }
$res = mysqli_query($conn, "SELECT username, password_hash FROM users ORDER BY id");
while ($row = mysqli_fetch_assoc($res)) {
    $hash = $row['password_hash'];
    $tests = ['password1','password2','password3','password4','password5','password6','password7','password8','password9','password10','password123'];
    echo "User: {$row['username']}\n";
    foreach ($tests as $p) {
        echo "  $p: " . (password_verify($p, $hash) ? 'OK' : 'FAIL') . "\n";
    }
    echo "\n";
}
