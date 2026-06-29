<?php
require_once __DIR__ . '/config.php';
requireLogin();

include __DIR__ . '/includes/header.php';

$productCountResult = mysqli_query($conn, 'SELECT COUNT(*) AS c FROM products');
$productCount = mysqli_fetch_assoc($productCountResult)['c'];

$supplierCountResult = mysqli_query($conn, 'SELECT COUNT(*) AS c FROM suppliers');
$supplierCount = mysqli_fetch_assoc($supplierCountResult)['c'];

$userCountResult = mysqli_query($conn, 'SELECT COUNT(*) AS c FROM users');
$userCount = mysqli_fetch_assoc($userCountResult)['c'];
?>
<section class="hero">
    <h2>Dashboard</h2>
    <p>Welcome, <?php echo e($_SESSION['full_name']); ?>. You are logged in as <?php echo e($_SESSION['role']); ?>.</p>
</section>
<section class="grid">
    <div class="stat"><h3>Products</h3><p><?php echo e($productCount); ?></p></div>
    <div class="stat"><h3>Suppliers</h3><p><?php echo e($supplierCount); ?></p></div>
    <div class="stat"><h3>Users</h3><p><?php echo e($userCount); ?></p></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>