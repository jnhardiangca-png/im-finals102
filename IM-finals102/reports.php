<?php
require_once __DIR__ . '/config.php';
requireLogin();

// summary stats
$productCountRes = mysqli_query($conn, 'SELECT COUNT(DISTINCT LOWER(TRIM(product_name))) AS c FROM products');
$productCount = mysqli_fetch_assoc($productCountRes)['c'];

$supplierCountRes = mysqli_query($conn, 'SELECT COUNT(*) AS c FROM suppliers');
$supplierCount = mysqli_fetch_assoc($supplierCountRes)['c'];

$totalStockValueRes = mysqli_query($conn, 'SELECT SUM(price * stock_quantity) AS total_value FROM products');
$totalStockValue = mysqli_fetch_assoc($totalStockValueRes)['total_value'] ?? 0;

// products list
$productsRes = mysqli_query($conn, "SELECT
    MIN(p.id) AS id,
    MIN(TRIM(p.product_name)) AS product_name,
    MIN(p.category) AS category,
    ROUND(SUM(p.price * p.stock_quantity) / GREATEST(SUM(p.stock_quantity), 1), 2) AS price,
    SUM(p.stock_quantity) AS stock_quantity,
    MIN(s.supplier_name) AS supplier_name
FROM products p
JOIN suppliers s ON p.supplier_id = s.id
GROUP BY LOWER(TRIM(p.product_name))
ORDER BY id DESC");
$products = mysqli_fetch_all($productsRes, MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h2>Reports</h2>
    <p>Overview of inventory and suppliers. Staff can view reports only; administrative actions are restricted to admins.</p>
</section>
<section class="grid">
    <div class="stat"><h3>Products</h3><p><?php echo e($productCount); ?></p></div>
    <div class="stat"><h3>Suppliers</h3><p><?php echo e($supplierCount); ?></p></div>
    <div class="stat"><h3>Stock Value</h3><p><?php echo e(number_format((float)$totalStockValue, 2)); ?></p></div>
</section>

<section class="card">
    <h3>Product Inventory</h3>
    <table>
        <thead>
            <tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Supplier</th><?php if ($_SESSION['role'] === 'admin'): ?><th>Actions</th><?php endif; ?></tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo e($product['product_name']); ?></td>
                    <td><?php echo e($product['category']); ?></td>
                    <td><?php echo e($product['price']); ?></td>
                    <td><?php echo e($product['stock_quantity']); ?></td>
                    <td><?php echo e($product['supplier_name']); ?></td>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <td class="actions">
                            <a href="products.php?edit=<?php echo e($product['id']); ?>">Edit</a>
                            <a href="products.php?delete=<?php echo e($product['id']); ?>" onclick="return confirm('Delete this product?');">Delete</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
