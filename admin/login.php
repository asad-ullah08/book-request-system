<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Redirect if already logged in as admin
if (isset($_SESSION['admin_id']) && $_SESSION['role'] === 'admin') {
    header("Location: /book-request-system/admin/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Both fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "SELECT * FROM admins WHERE username = ? AND role = 'admin'"
            );
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['role']           = 'admin';

                header("Location: /book-request-system/admin/dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } catch (PDOException $e) {
            error_log("Admin login error: " . $e->getMessage());
            $error = "Something went wrong. Please try again.";
        }
    }
}

require '../includes/header.php';
?>
<div class="container">
    <div class="card" style="max-width:480px; margin:auto;">
        <h2>🔑 Admin Login</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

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
            <button type="submit" class="btn btn-primary" style="width:100%">Login</button>
        </form>
    </div>
</div>
<?php require '../includes/footer.php'; ?>