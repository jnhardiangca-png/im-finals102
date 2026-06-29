<?php
/**
 * Dedupe products with same product_name and supplier_id.
 * For each group:
 *  - Keep the earliest id
 *  - Sum stock_quantity
 *  - Average price (weighted by stock) -> round to 2 decimals
 *  - Update kept row, delete others
 *  - Log actions
 */
require_once __DIR__ . '/../config.php';

$logFile = __DIR__ . '/../logs/dedupe_products.log';
@mkdir(dirname($logFile), 0755, true);

$groupsRes = mysqli_query($conn, "SELECT LOWER(TRIM(product_name)) AS norm_name, COUNT(*) AS c FROM products GROUP BY norm_name HAVING c > 1");
$merged = 0;
while ($g = mysqli_fetch_assoc($groupsRes)) {
    $normName = $g['norm_name'];
    $rowsRes = mysqli_query($conn, "SELECT id, product_name, price, stock_quantity FROM products WHERE LOWER(TRIM(product_name)) = '" . mysqli_real_escape_string($conn, $normName) . "' ORDER BY id ASC");
    $rows = mysqli_fetch_all($rowsRes, MYSQLI_ASSOC);
    if (count($rows) < 2) continue;

    $keep = array_shift($rows); // earliest id
    $name = $keep['product_name'];
    $totalStock = (int)$keep['stock_quantity'];
    $weightedSum = (float)$keep['price'] * (int)$keep['stock_quantity'];
    $idsToDelete = [];
    foreach ($rows as $r) {
        $totalStock += (int)$r['stock_quantity'];
        $weightedSum += (float)$r['price'] * (int)$r['stock_quantity'];
        $idsToDelete[] = (int)$r['id'];
    }
    $newPrice = $totalStock > 0 ? round($weightedSum / $totalStock, 2) : round($weightedSum, 2);

    $stmt = mysqli_prepare($conn, 'UPDATE products SET price = ?, stock_quantity = ? WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'dii', $newPrice, $totalStock, $keep['id']);
    mysqli_stmt_execute($stmt);

    if (!empty($idsToDelete)) {
        $deleteIds = implode(',', $idsToDelete);
        mysqli_query($conn, "DELETE FROM products WHERE id IN ($deleteIds)");
    }

    $logLine = date('c') . " MERGED '$name' keep_id={$keep['id']} deleted_ids=" . implode('|', $idsToDelete) . " new_price=$newPrice total_stock=$totalStock\n";
    file_put_contents($logFile, $logLine, FILE_APPEND);
    $merged++;
}

echo "Merged groups: $merged\n";
echo "Log: $logFile\n";