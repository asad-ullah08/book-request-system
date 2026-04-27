<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireSuperAdminLogin();

$success = '';
$error   = '';

// Handle add admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $username = trim(htmlspecialchars($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Username and password are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        try {
            $check = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
            $check->execute([$username]);
            if ($check->rowCount() > 0) {
                $error = "Username already exists.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt   = $pdo->prepare(
                    "INSERT INTO admins (username, password, role) VALUES (?, ?, 'admin')"
                );
                $stmt->execute([$username, $hashed]);
                $success = "Admin '{$username}' added successfully.";
            }
        } catch (PDOException $e) {
            error_log("Add admin error: " . $e->getMessage());
            $error = "Failed to add admin.";
        }
    }
}

// Handle delete admin (cannot delete superadmin)
if (isset($_GET['delete'])) {
    $admin_id = intval($_GET['delete']);
    if ($admin_id > 0) {
        try {
            $stmt = $pdo->prepare(
                "DELETE FROM admins WHERE id = ? AND role != 'superadmin'"
            );
            $stmt->execute([$admin_id]);

            if ($stmt->rowCount() > 0) {
                $success = "Admin deleted successfully.";
            } else {
                $error = "Cannot delete Super Admin or admin not found.";
            }
        } catch (PDOException $e) {
            error_log("Delete admin error: " . $e->getMessage());
            $error = "Failed to delete admin.";
        }
    }
}

// Fetch all admins
try {
    $admins = $pdo->query(
        "SELECT * FROM admins ORDER BY role DESC, created_at DESC"
    )->fetchAll();
} catch (PDOException $e) {
    error_log("Fetch admins error: " . $e->getMessage());
    $admins = [];
}

require '../includes/header.php';
?>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>🔑 Manage Admins</h2>
        <a href="dashboard.php" class="btn btn-primary">← Back</a>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

    <!-- Add Admin Form -->
    <div class="card" style="max-width:480px; margin-bottom:24px;">
        <h3>Add New Admin</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="add_admin" class="btn btn-success">
                + Add Admin
            </button>
        </form>
    </div>

    <!-- Admins Table -->
    <div class="card">
        <h3>All Admins</h3>
        <?php if (empty($admins)): ?>
            <p style="color:#888;">No admins found.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $i => $adm): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($adm['username']) ?></td>
                    <td>
                        <span class="badge"
                              style="background:<?= $adm['role'] === 'superadmin' ? '#8e44ad' : '#2980b9' ?>;
                                     color:white;">
                            <?= ucfirst($adm['role']) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($adm['created_at'])) ?></td>
                    <td>
                        <?php if ($adm['role'] !== 'superadmin'): ?>
                            <a href="manage_admins.php?delete=<?= $adm['id'] ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Delete admin <?= htmlspecialchars($adm['username']) ?>?')">
                               Delete
                            </a>
                        <?php else: ?>
                            <span style="color:#aaa; font-size:13px;">Protected</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?php require '../includes/footer.php'; ?>