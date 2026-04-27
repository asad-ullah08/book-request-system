<?php
function requireUserLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
        header("Location: /book-request-system/user/login.php");
        exit();
    }
}

function requireAdminLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: /book-request-system/admin/login.php");
        exit();
    }
}

function requireSuperAdminLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'superadmin') {
        header("Location: /book-request-system/superadmin/login.php");
        exit();
    }
}