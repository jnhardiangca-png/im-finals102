<?php
require_once __DIR__ . '/config.php';
requireLogin();

$search = trim($_GET['search'] ?? '');
$query = 'SELECT
    MIN(p.id) AS id,
    MIN(TRIM(p.product_name)) AS product_name,
    MIN(p.category) AS category,
    ROUND(SUM(p.price * p.stock_quantity) / GREATEST(SUM(p.stock_quantity), 1), 2) AS price,
    SUM(p.stock_quantity) AS stock_quantity,
    MIN(s.supplier_name) AS supplier_name,
    MIN(u.full_name) AS created_by
FROM products p
JOIN suppliers s ON p.supplier_id = s.id
LEFT JOIN users u ON p.created_by = u.id';
if ($search !== '') {
    $searchSafe = mysqli_real_escape_string($conn, $search);
    $query .= " WHERE p.product_name LIKE '%$searchSafe%' OR p.category LIKE '%$searchSafe%' OR s.supplier_name LIKE '%$searchSafe%'";
}
$query .= ' GROUP BY LOWER(TRIM(p.product_name)) ORDER BY id DESC';

$result = mysqli_query($conn, $query);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    requireRole(['admin','staff']);
    $productName = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock_quantity'] ?? 0);
    $supplierId = (int) ($_POST['supplier_id'] ?? 0);
    if ($productName !== '' && $category !== '' && $supplierId > 0) {
        // if product exists (case-insensitive), merge: add stock and update weighted price
        $stmtChk = mysqli_prepare($conn, 'SELECT id, price, stock_quantity FROM products WHERE LOWER(TRIM(product_name)) = LOWER(TRIM(?)) LIMIT 1');
        mysqli_stmt_bind_param($stmtChk, 's', $productName);
        mysqli_stmt_execute($stmtChk);
        $resChk = mysqli_stmt_get_result($stmtChk);
        $existing = mysqli_fetch_assoc($resChk);
        if ($existing) {
            $keepId = (int) $existing['id'];
            $existingPrice = (float) $existing['price'];
            $existingStock = (int) $existing['stock_quantity'];
            $addedStock = $stock;
            $totalStock = $existingStock + $addedStock;
            $weightedSum = ($existingPrice * $existingStock) + ($price * $addedStock);
            $newPrice = $totalStock > 0 ? round($weightedSum / $totalStock, 2) : $price;

            $upd = mysqli_prepare($conn, 'UPDATE products SET price = ?, stock_quantity = ? WHERE id = ?');
            mysqli_stmt_bind_param($upd, 'dii', $newPrice, $totalStock, $keepId);
            mysqli_stmt_execute($upd);

            // delete any other duplicates for this name, keep keepId
            $delSql = "DELETE FROM products WHERE LOWER(TRIM(product_name)) = LOWER(TRIM('" . mysqli_real_escape_string($conn, $productName) . "')) AND id != $keepId";
            mysqli_query($conn, $delSql);

            $_SESSION['flash_success'] = 'Existing product updated (stock aggregated).';
            header('Location: products.php');
            exit;
        }

        try {
            $stmt = mysqli_prepare($conn, 'INSERT INTO products (product_name, category, price, stock_quantity, supplier_id, created_by) VALUES (?, ?, ?, ?, ?, ?)');
            if (!$stmt) throw new Exception('Prepare failed: ' . mysqli_error($conn));
            mysqli_stmt_bind_param($stmt, 'ssdiii', $productName, $category, $price, $stock, $supplierId, $_SESSION['user_id']);
            mysqli_stmt_execute($stmt);
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $_SESSION['flash_success'] = 'Product added.';
            } else {
                $_SESSION['flash_error'] = 'No product was added.';
            }
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Error adding product: ' . $e->getMessage();
            @file_put_contents(__DIR__ . '/logs/errors.log', date('c') . " ADD ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
        }
        header('Location: products.php');
        exit;
    }
    $_SESSION['flash_error'] = 'Please complete all required product fields.';
}

if (isset($_GET['delete'])) {
    requireRole(['admin']);
    $id = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, 'DELETE FROM products WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash_success'] = 'Product deleted.';
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    if (!in_array($_SESSION['role'], ['admin','staff'], true)) {
        $_SESSION['flash_error'] = 'You do not have permission to edit products.';
        header('Location: products.php');
        exit;
    }
    $id = (int) ($_POST['id'] ?? 0);
    $productName = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock_quantity'] ?? 0);
    $supplierId = (int) ($_POST['supplier_id'] ?? 0);
    // prevent duplicate product name globally (case-insensitive, excluding current product)
    $chk = mysqli_prepare($conn, 'SELECT COUNT(*) AS c FROM products WHERE LOWER(TRIM(product_name)) = LOWER(TRIM(?)) AND id != ?');
    mysqli_stmt_bind_param($chk, 'si', $productName, $id);
    mysqli_stmt_execute($chk);
    $chkRes = mysqli_stmt_get_result($chk);
    $exists = mysqli_fetch_assoc($chkRes)['c'] ?? 0;
    if ($exists > 0) {
        $_SESSION['flash_error'] = 'Another product with that name already exists.';
        header('Location: products.php');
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
        @file_put_contents(__DIR__ . '/logs/errors.log', date('c') . " UPDATE ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    }
    header('Location: products.php');
    exit;
}

$suppliers = mysqli_fetch_all(mysqli_query($conn, 'SELECT id, supplier_name FROM suppliers ORDER BY supplier_name'), MYSQLI_ASSOC);
include __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h2>Products</h2>
    <form method="get" class="row">
        <input type="text" name="search" placeholder="Search products or suppliers" value="<?php echo e($search); ?>">
        <button type="submit">Search</button>
    </form>
    <h3>Add Product</h3>
    <form method="post">
        <input type="hidden" name="add_product" value="1">
        <input type="text" name="product_name" placeholder="Product Name" required>
        <input type="text" name="category" placeholder="Category" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="stock_quantity" placeholder="Stock" required>
        <select name="supplier_id" required>
            <option value="">Select Supplier</option>
            <?php foreach ($suppliers as $supplier): ?>
                <option value="<?php echo e($supplier['id']); ?>"><?php echo e($supplier['supplier_name']); ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Add Product</button>
    </form>
</section>
<section class="card">
    <table>
        <thead>
            <tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Supplier</th><th>Added By</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo e($product['product_name']); ?></td>
                    <td><?php echo e($product['category']); ?></td>
                    <td><?php echo e($product['price']); ?></td>
                    <td><?php echo e($product['stock_quantity']); ?></td>
                    <td><?php echo e($product['supplier_name']); ?></td>
                    <td><?php echo e($product['created_by']); ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?php echo e($product['id']); ?>">Edit</a>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="products.php?delete=<?php echo e($product['id']); ?>" onclick="return confirm('Delete this product?');">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>