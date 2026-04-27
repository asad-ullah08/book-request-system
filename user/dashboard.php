<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireUserLogin();

$user_id = $_SESSION['user_id'];
$notifications = [];
$requests      = [];

try {
    // Fetch all requests for this user
    $stmt = $pdo->prepare(
        "SELECT * FROM book_requests WHERE user_id = ? ORDER BY created_at DESC"
    );
    $stmt->execute([$user_id]);
    $requests = $stmt->fetchAll();

    // Build notifications for status changes
    foreach ($requests as $req) {
        if (!empty($req['prev_status']) && $req['prev_status'] !== $req['status']) {
            $notifications[] =
                "Your request for <strong>" . htmlspecialchars($req['book_title']) .
                "</strong> is now <strong>" . ucfirst(str_replace('_', ' ', $req['status'])) .
                "</strong>.";
        }
    }
} catch (PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
}

require '../includes/header.php';
?>
<div class="container">

    <!-- Notifications -->
    <?php foreach ($notifications as $note): ?>
        <div class="alert alert-info">🔔 <?= $note ?></div>
    <?php endforeach; ?>

    <!-- Stats row -->
    <div style="display:flex; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
        <?php
        $total     = count($requests);
        $pending   = count(array_filter($requests, fn($r) => $r['status'] === 'pending'));
        $progress  = count(array_filter($requests, fn($r) => $r['status'] === 'in_progress'));
        $completed = count(array_filter($requests, fn($r) => $r['status'] === 'completed'));
        ?>
        <?php foreach ([
            ['Total Requests',  $total,     '#3498db'],
            ['Pending',         $pending,   '#f39c12'],
            ['In Progress',     $progress,  '#2980b9'],
            ['Completed',       $completed, '#27ae60'],
        ] as [$label, $count, $color]): ?>
        <div class="card" style="flex:1; min-width:140px; text-align:center; border-top:4px solid <?= $color ?>;">
            <div style="font-size:28px; font-weight:bold; color:<?= $color ?>;"><?= $count ?></div>
            <div style="font-size:13px; color:#666;"><?= $label ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Requests table -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h2 style="margin:0;">My Book Requests</h2>
            <a href="request_book.php" class="btn btn-primary">+ New Request</a>
        </div>

        <?php if (empty($requests)): ?>
            <p style="color:#888; text-align:center; padding:30px 0;">
                No requests yet. <a href="request_book.php">Request your first book!</a>
            </p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Book Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $i => $req): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($req['book_title']) ?></td>
                    <td><?= htmlspecialchars($req['category']) ?></td>
                    <td>
                        <span class="badge badge-<?= $req['status'] ?>">
                            <?= ucfirst(str_replace('_', ' ', $req['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($req['created_at'])) ?></td>
                    <td>
                        <?php if ($req['status'] === 'pending'): ?>
                            <a href="cancel_request.php?id=<?= $req['id'] ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Cancel this request?')">
                               Cancel
                            </a>
                        <?php else: ?>
                            <span style="color:#aaa; font-size:13px;">—</span>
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