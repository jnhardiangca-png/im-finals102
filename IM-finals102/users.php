<?php
require_once __DIR__ . '/config.php';
requireRole(['admin']);

$search = trim($_GET['search'] ?? '');
$query = 'SELECT * FROM users';
if ($search !== '') {
    $searchSafe = mysqli_real_escape_string($conn, $search);
    $query .= " WHERE username LIKE '%$searchSafe%' OR full_name LIKE '%$searchSafe%'";
}
$query .= ' ORDER BY id DESC';

$result = mysqli_query($conn, $query);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] === 'admin' ? 'admin' : 'staff';
    if ($username !== '' && $fullName !== '' && $password !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, 'INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $username, $hash, $fullName, $role);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash_success'] = 'User added.';
        header('Location: users.php');
        exit;
    }
    $_SESSION['flash_error'] = 'All user fields are required.';
}

// Delete user (admin only) - protect self-delete and last-admin deletion
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id === $_SESSION['user_id']) {
        $_SESSION['flash_error'] = 'You cannot delete your own account.';
        header('Location: users.php');
        exit;
    }

    // prevent deleting the last admin
    $adminCountRes = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role = 'admin'");
    $adminCount = (int) mysqli_fetch_assoc($adminCountRes)['c'];
    $isTargetAdminRes = mysqli_query($conn, "SELECT role FROM users WHERE id = $id");
    $target = mysqli_fetch_assoc($isTargetAdminRes);
    if ($target && $target['role'] === 'admin' && $adminCount <= 1) {
        $_SESSION['flash_error'] = 'Cannot delete the only admin account.';
        header('Location: users.php');
        exit;
    }

    $stmt = mysqli_prepare($conn, 'DELETE FROM users WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash_success'] = 'User deleted.';
    header('Location: users.php');
    exit;
}

// Edit user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] === 'admin' ? 'admin' : 'staff';

    if ($username === '' || $fullName === '') {
        $_SESSION['flash_error'] = 'Username and full name are required.';
    } else {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, full_name = ?, password_hash = ?, role = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'ssssi', $username, $fullName, $hash, $role, $id);
        } else {
            $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, full_name = ?, role = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'sssi', $username, $fullName, $role, $id);
        }
        mysqli_stmt_execute($stmt);
        $_SESSION['flash_success'] = 'User updated.';
        header('Location: users.php');
        exit;
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h2>Users</h2>
    <form method="get" class="row">
        <input type="text" name="search" placeholder="Search users" value="<?php echo e($search); ?>">
        <button type="submit">Search</button>
    </form>
    <h3>Add User</h3>
    <form method="post">
        <input type="hidden" name="add_user" value="1">
        <input type="text" name="username" placeholder="Username" required>
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit">Add User</button>
    </form>
</section>
<section class="card">
    <table>
        <thead><tr><th>Username</th><th>Name</th><th>Role</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo e($user['username']); ?></td>
                    <td><?php echo e($user['full_name']); ?></td>
                    <td><?php echo e($user['role']); ?></td>
                    <td class="actions">
                        <a href="users.php?edit=<?php echo e($user['id']); ?>">Edit</a>
                        <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                            <a href="users.php?delete=<?php echo e($user['id']); ?>" onclick="return confirm('Delete this user?');">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php if (isset($_GET['edit'])):
    $editId = (int) $_GET['edit'];
    $editUserRes = mysqli_query($conn, "SELECT * FROM users WHERE id = $editId");
    $editUser = mysqli_fetch_assoc($editUserRes);
?>
<section class="card">
    <h3>Edit User</h3>
    <form method="post">
        <input type="hidden" name="edit_user" value="1">
        <input type="hidden" name="id" value="<?php echo e($editUser['id']); ?>">
        <input type="text" name="username" value="<?php echo e($editUser['username']); ?>" required>
        <input type="text" name="full_name" value="<?php echo e($editUser['full_name']); ?>" required>
        <input type="password" name="password" placeholder="New password (leave blank to keep)">
        <select name="role">
            <option value="staff" <?php echo $editUser['role'] === 'staff' ? 'selected' : ''; ?>>Staff</option>
            <option value="admin" <?php echo $editUser['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>
        <button type="submit">Update User</button>
    </form>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>