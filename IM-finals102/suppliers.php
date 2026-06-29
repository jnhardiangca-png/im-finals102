<?php
require_once __DIR__ . '/config.php';
requireRole(['admin']);

$search = trim($_GET['search'] ?? '');
$query = 'SELECT * FROM suppliers';
if ($search !== '') {
    $searchSafe = mysqli_real_escape_string($conn, $search);
    $query .= " WHERE supplier_name LIKE '%$searchSafe%' OR contact_person LIKE '%$searchSafe%' OR address LIKE '%$searchSafe%'";
}
$query .= ' ORDER BY id DESC';

$result = mysqli_query($conn, $query);
$suppliers = mysqli_fetch_all($result, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_supplier'])) {
    $name = trim($_POST['supplier_name'] ?? '');
    $contact = trim($_POST['contact_person'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($name !== '' && $contact !== '' && $phone !== '' && $address !== '') {
        $chk = mysqli_prepare($conn, 'SELECT COUNT(*) AS c FROM suppliers WHERE LOWER(TRIM(supplier_name)) = LOWER(TRIM(?))');
        mysqli_stmt_bind_param($chk, 's', $name);
        mysqli_stmt_execute($chk);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($chk));
        if (($existing['c'] ?? 0) > 0) {
            $_SESSION['flash_error'] = 'A supplier with that name already exists.';
            header('Location: suppliers.php');
            exit;
        }

        $stmt = mysqli_prepare($conn, 'INSERT INTO suppliers (supplier_name, contact_person, phone, address) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $name, $contact, $phone, $address);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash_success'] = 'Supplier added.';
        header('Location: suppliers.php');
        exit;
    }
    $_SESSION['flash_error'] = 'All supplier fields are required.';
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, 'DELETE FROM suppliers WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash_success'] = 'Supplier deleted.';
    header('Location: suppliers.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_supplier'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['supplier_name'] ?? '');
    $contact = trim($_POST['contact_person'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $chk = mysqli_prepare($conn, 'SELECT COUNT(*) AS c FROM suppliers WHERE LOWER(TRIM(supplier_name)) = LOWER(TRIM(?)) AND id != ?');
    mysqli_stmt_bind_param($chk, 'si', $name, $id);
    mysqli_stmt_execute($chk);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($chk));
    if (($existing['c'] ?? 0) > 0) {
        $_SESSION['flash_error'] = 'Another supplier with that name already exists.';
        header('Location: suppliers.php?edit=' . $id);
        exit;
    }

    $stmt = mysqli_prepare($conn, 'UPDATE suppliers SET supplier_name = ?, contact_person = ?, phone = ?, address = ? WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'ssssi', $name, $contact, $phone, $address, $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash_success'] = 'Supplier updated.';
    header('Location: suppliers.php');
    exit;
}

include __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h2>Suppliers</h2>
    <form method="get" class="row">
        <input type="text" name="search" placeholder="Search suppliers" value="<?php echo e($search); ?>">
        <button type="submit">Search</button>
    </form>
    <h3>Add Supplier</h3>
    <form method="post">
        <input type="hidden" name="add_supplier" value="1">
        <input type="text" name="supplier_name" placeholder="Supplier Name" required>
        <input type="text" name="contact_person" placeholder="Contact Person" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="address" placeholder="Address" required>
        <button type="submit">Add Supplier</button>
    </form>
</section>
<section class="card">
    <table>
        <thead><tr><th>Name</th><th>Contact</th><th>Phone</th><th>Address</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($suppliers as $supplier): ?>
                <tr>
                    <td><?php echo e($supplier['supplier_name']); ?></td>
                    <td><?php echo e($supplier['contact_person']); ?></td>
                    <td><?php echo e($supplier['phone']); ?></td>
                    <td><?php echo e($supplier['address']); ?></td>
                    <td class="actions">
                        <a href="suppliers.php?edit=<?php echo e($supplier['id']); ?>">Edit</a>
                        <a href="suppliers.php?delete=<?php echo e($supplier['id']); ?>" onclick="return confirm('Delete this supplier?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php if (isset($_GET['edit'])): $editId = (int) $_GET['edit']; $editSupplier = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT * FROM suppliers WHERE id = ' . $editId)); ?>
<section class="card">
    <h3>Edit Supplier</h3>
    <form method="post">
        <input type="hidden" name="edit_supplier" value="1">
        <input type="hidden" name="id" value="<?php echo e($editSupplier['id']); ?>">
        <input type="text" name="supplier_name" value="<?php echo e($editSupplier['supplier_name']); ?>" required>
        <input type="text" name="contact_person" value="<?php echo e($editSupplier['contact_person']); ?>" required>
        <input type="text" name="phone" value="<?php echo e($editSupplier['phone']); ?>" required>
        <input type="text" name="address" value="<?php echo e($editSupplier['address']); ?>" required>
        <button type="submit">Update Supplier</button>
    </form>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>