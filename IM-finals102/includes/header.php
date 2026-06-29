<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nesh Beauty Products</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <header class="topbar">
        <h1>Nesh Beauty Products</h1>
        <nav>
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php">Dashboard</a>
                    <a href="products.php">Products</a>
                    <a href="reports.php">Reports</a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="suppliers.php">Suppliers</a>
                    <a href="users.php">Users</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert success"><?php echo e($_SESSION['flash_success']); ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert error"><?php echo e($_SESSION['flash_error']); ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <main>
