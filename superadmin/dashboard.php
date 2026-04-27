<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireSuperAdminLogin();

require '../includes/header.php';
?>
<div class="container">
    <h2>👑 Super Admin Dashboard</h2>

    <div style="display:flex; gap:16px; flex-wrap:wrap; margin-bottom:30px;">
        <a href="manage_requests.php" class="card" style="flex:1; min-width:160px;
            text-align:center; text-decoration:none; border-top:4px solid #e74c3c;">
            <div style="font-size:32px;">📋</div>
            <div style="font-weight:bold; color:#e74c3c; margin-top:8px;">Manage Requests</div>
            <div style="font-size:12px; color:#888; margin-top:4px;">
                Edit status, delete requests
            </div>
        </a>
        <a href="manage_users.php" class="card" style="flex:1; min-width:160px;
            text-align:center; text-decoration:none; border-top:4px solid #3498db;">
            <div style="font-size:32px;">👤</div>
            <div style="font-weight:bold; color:#3498db; margin-top:8px;">Manage Users</div>
            <div style="font-size:12px; color:#888; margin-top:4px;">
                Reset passwords, remove users
            </div>
        </a>
        <a href="manage_admins.php" class="card" style="flex:1; min-width:160px;
            text-align:center; text-decoration:none; border-top:4px solid #8e44ad;">
            <div style="font-size:32px;">🔑</div>
            <div style="font-weight:bold; color:#8e44ad; margin-top:8px;">Manage Admins</div>
            <div style="font-size:12px; color:#888; margin-top:4px;">
                Add or remove admins
            </div>
        </a>
    </div>
</div>
<?php require '../includes/footer.php'; ?>