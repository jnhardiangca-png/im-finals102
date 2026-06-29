<?php
require_once __DIR__ . '/config.php';
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h2>Manage Your Beauty Products Store</h2>
    <p>Nesh Beauty Products is a simple inventory and staff management system for a beauty shop. Track products, suppliers, and users in one place.</p>
    <div class="row">
        <a href="register.php"><button>Register</button></a>
        <a href="login.php"><button class="secondary">Login</button></a>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
