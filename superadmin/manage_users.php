<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireSuperAdminLogin();

$success = '';
$error   = '';

// Handle password reset
if (isset($_GET['reset'])) {
    $user_id = intval($_GET['reset']);
    if ($user_id > 0) {
        try {
            $newPass = 'Pass' . rand(1000, 9999);
            $hashed  = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt    = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed, $user_id]);
            $success = "Password reset. New password: <strong>{$newPass}</strong>";
        } catch (PDOException $e) {
            error_log("Reset password error: " . $e->getMessage());
            $error = "Failed to reset password.";
        }
    }
}

// Handle user delete
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    if ($user_id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = "User deleted successfully.";
        } catch (PDOException $e) {
            error_log("Delete user error: " . $e->getMessage());
            $error = "Failed to delete user.";
        }
    }
}

// Fetch all users with request count
try {
    $users = $pdo->query(
        "SELECT u.*, COUNT(br.id) AS request_count
         FROM users u
         LEFT JOIN book_requests br ON u.id = br.user_id
         GROUP BY u.id
         ORDER BY u.created_at DESC"
    )->fetchAll();
} catch (PDOException $e) {
    error_log("Fetch users error: " . $e->getMessage());
    $users = [];
}

require '../includes/header.php';
?>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>👤 Manage Users</h2>
        <a href="dashboard.php" class="btn btn-primary">← Back</a>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

    <div class="card">
        <?php if (empty($users)): ?>
            <p style="color:#888; text-align:center; padding:20px;">No users found.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Requests</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $user): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= $user['request_count'] ?></td>
                    <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                    <td style="display:flex; gap:8px;">
                        <a href="manage_users.php?reset=<?= $user['id'] ?>"
                           class="btn btn-warning"
                           onclick="return confirm('Reset password for <?= htmlspecialchars($user['username']) ?>?')">
                           Reset Pass
                        </a>
                        <a href="manage_users.php?delete=<?= $user['id'] ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Delete user <?= htmlspecialchars($user['username']) ?> and all their data?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?php require '../includes/footer.php'; ?>