<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireSuperAdminLogin();

$success = '';
$error   = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $req_id     = intval($_POST['request_id'] ?? 0);
    $new_status = $_POST['new_status'] ?? '';
    $allowed    = ['pending', 'in_progress', 'completed'];

    if ($req_id > 0 && in_array($new_status, $allowed)) {
        try {
            // Save prev_status before updating so user gets notification
            $stmt = $pdo->prepare(
                "UPDATE book_requests
                 SET prev_status = status, status = ?
                 WHERE id = ?"
            );
            $stmt->execute([$new_status, $req_id]);
            $success = "Request status updated successfully.";
        } catch (PDOException $e) {
            error_log("Update status error: " . $e->getMessage());
            $error = "Failed to update status.";
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $req_id = intval($_GET['delete']);
    if ($req_id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM book_requests WHERE id = ?");
            $stmt->execute([$req_id]);
            $success = "Request deleted successfully.";
        } catch (PDOException $e) {
            error_log("Delete request error: " . $e->getMessage());
            $error = "Failed to delete request.";
        }
    }
}

// Fetch all requests
try {
    $requests = $pdo->query(
        "SELECT * FROM book_requests ORDER BY created_at DESC"
    )->fetchAll();
} catch (PDOException $e) {
    error_log("Fetch requests error: " . $e->getMessage());
    $requests = [];
}

require '../includes/header.php';
?>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>📋 Manage Book Requests</h2>
        <a href="dashboard.php" class="btn btn-primary">← Back</a>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

    <div class="card">
        <?php if (empty($requests)): ?>
            <p style="color:#888; text-align:center; padding:20px;">No requests found.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Book Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $i => $req): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($req['username']) ?></td>
                    <td><?= htmlspecialchars($req['email']) ?></td>
                    <td><?= htmlspecialchars($req['book_title']) ?></td>
                    <td><?= htmlspecialchars($req['category']) ?></td>
                    <td>
                        <!-- Inline status update form -->
                        <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="request_id"
                                   value="<?= $req['id'] ?>">
                            <select name="new_status" onchange="this.form.submit()"
                                    style="padding:4px 8px; border-radius:4px; border:1px solid #ccc; font-size:13px;">
                                <option value="pending"
                                    <?= $req['status'] === 'pending'     ? 'selected' : '' ?>>
                                    Pending
                                </option>
                                <option value="in_progress"
                                    <?= $req['status'] === 'in_progress' ? 'selected' : '' ?>>
                                    In Progress
                                </option>
                                <option value="completed"
                                    <?= $req['status'] === 'completed'   ? 'selected' : '' ?>>
                                    Completed
                                </option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </td>
                    <td><?= date('d M Y', strtotime($req['created_at'])) ?></td>
                    <td>
                        <a href="manage_requests.php?delete=<?= $req['id'] ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Delete this request permanently?')">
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