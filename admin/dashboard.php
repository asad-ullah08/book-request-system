<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireAdminLogin();

$stats = [
    'total_users'    => 0,
    'total_requests' => 0,
    'in_progress'    => 0,
    'completed'      => 0,
];

try {
    $row = $pdo->query(
        "SELECT
            COUNT(DISTINCT user_id)                          AS total_users,
            COUNT(*)                                         AS total_requests,
            SUM(status = 'in_progress')                     AS in_progress,
            SUM(status = 'completed')                       AS completed
         FROM book_requests"
    )->fetch();

    if ($row) {
        $stats['total_users']    = $row['total_users']    ?? 0;
        $stats['total_requests'] = $row['total_requests'] ?? 0;
        $stats['in_progress']    = $row['in_progress']    ?? 0;
        $stats['completed']      = $row['completed']      ?? 0;
    }
} catch (PDOException $e) {
    error_log("Admin dashboard error: " . $e->getMessage());
}

require '../includes/header.php';
?>
<div class="container">
    <h2>🔑 Admin Dashboard</h2>

    <!-- Stat Cards -->
    <div style="display:flex; gap:16px; flex-wrap:wrap; margin-bottom:30px;">
        <?php foreach ([
            ['Total Unique Users',    $stats['total_users'],    '#8e44ad'],
            ['Total Book Requests',   $stats['total_requests'], '#2980b9'],
            ['Requests In Progress',  $stats['in_progress'],    '#f39c12'],
            ['Completed Requests',    $stats['completed'],      '#27ae60'],
        ] as [$label, $value, $color]): ?>
        <div class="card" style="flex:1; min-width:160px; text-align:center;
                                  border-top:4px solid <?= $color ?>;">
            <div style="font-size:36px; font-weight:bold; color:<?= $color ?>;">
                <?= intval($value) ?>
            </div>
            <div style="font-size:13px; color:#666; margin-top:6px;"><?= $label ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent requests table (view only) -->
    <div class="card">
        <h3>Recent Book Requests</h3>
        <?php
        try {
            $requests = $pdo->query(
                "SELECT br.*, u.email FROM book_requests br
                 JOIN users u ON br.user_id = u.id
                 ORDER BY br.created_at DESC LIMIT 20"
            )->fetchAll();
        } catch (PDOException $e) {
            error_log("Admin requests fetch error: " . $e->getMessage());
            $requests = [];
        }
        ?>
        <?php if (empty($requests)): ?>
            <p style="color:#888; text-align:center; padding:20px;">No requests yet.</p>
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
                        <span class="badge badge-<?= $req['status'] ?>">
                            <?= ucfirst(str_replace('_', ' ', $req['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($req['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?php require '../includes/footer.php'; ?>