<?php
$hash = '$2y$10$GsmFH4RXLj4z7tovQeFfD.kO4tud5V.t3G3UaOtyv4t4gVQzA5M9e';
$tests = array_merge(['password123'], array_map(fn($i) => 'password'.$i, range(1,10)));
foreach ($tests as $p) {
    echo "$p: " . (password_verify($p, $hash) ? 'OK' : 'FAIL') . PHP_EOL;
}
