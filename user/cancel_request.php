<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireUserLogin();

$request_id = intval($_GET['id'] ?? 0);
$user_id    = $_SESSION['user_id'];

if ($request_id > 0) {
    try {
        // Only cancel if it belongs to this user AND is still pending
        $stmt = $pdo->prepare(
            "DELETE FROM book_requests
             WHERE id = ? AND user_id = ? AND status = 'pending'"
        );
        $stmt->execute([$request_id, $user_id]);
    } catch (PDOException $e) {
        error_log("Cancel request error: " . $e->getMessage());
    }
}

header("Location: /book-request-system/user/dashboard.php");
exit();