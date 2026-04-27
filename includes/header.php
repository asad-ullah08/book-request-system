<?php
// header.php - Common HTML head and navbar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Request System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f8; color: #333; }

        .navbar {
            background: #2c3e50; color: white;
            padding: 14px 30px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .navbar a:hover { text-decoration: underline; }
        .navbar .brand { font-size: 18px; font-weight: bold; }

        .container { max-width: 960px; margin: 40px auto; padding: 0 20px; }

        .card {
            background: white; border-radius: 8px;
            padding: 30px; margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        .form-group input, .form-group select {
            width: 100%; padding: 10px 12px;
            border: 1px solid #ccc; border-radius: 5px; font-size: 14px;
        }

        .btn {
            display: inline-block; padding: 10px 22px;
            border: none; border-radius: 5px;
            cursor: pointer; font-size: 14px; text-decoration: none;
        }
        .btn-primary { background: #2c3e50; color: white; }
        .btn-primary:hover { background: #1a252f; }
        .btn-danger  { background: #e74c3c; color: white; }
        .btn-danger:hover  { background: #c0392b; }
        .btn-success { background: #27ae60; color: white; }
        .btn-success:hover { background: #1e8449; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-warning:hover { background: #d68910; }

        .alert { padding: 12px 16px; border-radius: 5px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-info    { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f0f3f5; font-weight: bold; }
        tr:hover { background: #fafafa; }

        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 12px; font-size: 12px; font-weight: bold;
        }
        .badge-pending     { background: #fff3cd; color: #856404; }
        .badge-in_progress { background: #cce5ff; color: #004085; }
        .badge-completed   { background: #d4edda; color: #155724; }

        h2 { margin-bottom: 20px; color: #2c3e50; }
        h3 { margin-bottom: 16px; color: #2c3e50; }
    </style>
</head>
<body>
<nav class="navbar">
    <span class="brand">📚 Book Request System</span>
    <div>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
            <span>👑 <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            <a href="/book-request-system/superadmin/dashboard.php">Dashboard</a>
            <a href="/book-request-system/logout.php">Logout</a>

        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <span>🔑 <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            <a href="/book-request-system/admin/dashboard.php">Dashboard</a>
            <a href="/book-request-system/logout.php">Logout</a>

        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
            <span>👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="/book-request-system/user/dashboard.php">Dashboard</a>
            <a href="/book-request-system/logout.php">Logout</a>

        <?php else: ?>
            <a href="/book-request-system/user/login.php">User Login</a>
            <a href="/book-request-system/admin/login.php">Admin Login</a>
            <a href="/book-request-system/superadmin/login.php">Super Admin</a>
        <?php endif; ?>
    </div>
</nav>