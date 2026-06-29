<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');

    if ($username === '' || $password === '' || $fullName === '') {
        $_SESSION['flash_error'] = 'All fields are required.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, 'INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, "staff")');
        mysqli_stmt_bind_param($stmt, 'sss', $username, $hash, $fullName);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['flash_success'] = 'Registration successful. Please login.';
            header('Location: login.php');
            exit;
        }
        $_SESSION['flash_error'] = 'Username is already taken.';
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="form-card">
    <h2>Register</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Create Account</button>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>