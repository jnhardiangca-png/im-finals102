<?php
require_once __DIR__ . '/config.php';
requireRole(['admin','staff']);

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['flash_error'] = 'Invalid product id.';
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock_quantity'] ?? 0);
    $supplierId = (int) ($_POST['supplier_id'] ?? 0);

    $chk = mysqli_prepare($conn, 'SELECT COUNT(*) AS c FROM products WHERE LOWER(TRIM(product_name)) = LOWER(TRIM(?)) AND id != ?');
    mysqli_stmt_bind_param($chk, 'si', $productName, $id);
    mysqli_stmt_execute($chk);
    $chkRes = mysqli_stmt_get_result($chk);
    $exists = mysqli_fetch_assoc($chkRes)['c'] ?? 0;
    if ($exists > 0) {
        $_SESSION['flash_error'] = 'Another product with that name already exists.';
        header('Location: edit.php?id=' . $id);
        exit;
    }

    try {
        $stmt = mysqli_prepare($conn, 'UPDATE products SET product_name = ?, category = ?, price = ?, stock_quantity = ?, supplier_id = ? WHERE id = ?');
        if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($conn));
        mysqli_stmt_bind_param($stmt, 'ssdiii', $productName, $category, $price, $stock, $supplierId, $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION['flash_success'] = 'Product updated.';
        } else {
            $_SESSION['flash_error'] = 'No changes saved (product may not exist or values unchanged).';
        }
    } catch (Exception $e) {
        $_SESSION['flash_error'] = 'Error updating product: ' . $e->getMessage();
        @file_put_contents(__DIR__ . '/logs/errors.log', date('c') . " EDIT PAGE UPDATE ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    }
    header('Location: products.php');
    exit;
}

$productRes = mysqli_query($conn, 'SELECT * FROM products WHERE id = ' . $id);
$product = mysqli_fetch_assoc($productRes);
if (!$product) {
    $_SESSION['flash_error'] = 'Product not found.';
    header('Location: products.php');
    exit;
}

$suppliers = mysqli_fetch_all(mysqli_query($conn, 'SELECT id, supplier_name FROM suppliers ORDER BY supplier_name'), MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h3>Edit Product</h3>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo e($product['id']); ?>">
        <input type="text" name="product_name" value="<?php echo e($product['product_name']); ?>" required>
        <input type="text" name="category" value="<?php echo e($product['category']); ?>" required>
        <input type="number" step="0.01" name="price" value="<?php echo e($product['price']); ?>" required>
        <input type="number" name="stock_quantity" value="<?php echo e($product['stock_quantity']); ?>" required>
        <select name="supplier_id" required>
            <?php foreach ($suppliers as $supplier): ?>
                <option value="<?php echo e($supplier['id']); ?>" <?php echo $supplier['id'] == $product['supplier_id'] ? 'selected' : ''; ?>><?php echo e($supplier['supplier_name']); ?></option>
            <?php endforeach; ?>
        </select>
        <div class="row">
            <button type="submit">Save Changes</button>
            <a href="products.php"><button type="button" class="secondary">Cancel</button></a>
        </div>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
