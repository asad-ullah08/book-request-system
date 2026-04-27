<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Must be logged in as user
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit();
}

// Must be POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit();
}

$category = trim($_POST['category'] ?? '');

// Map category to API query
$queryMap = [
    'App Development'    => 'web+development',
    'Mobile Development' => 'mobile+development',
    'AI'                 => 'artificial+intelligence'
];

if (!array_key_exists($category, $queryMap)) {
    echo json_encode(['success' => false, 'message' => 'Invalid category.']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // --- Rate limit check: max 5 calls per 24 hours ---
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) as call_count FROM api_calls
         WHERE user_id = ? AND called_at >= NOW() - INTERVAL 24 HOUR"
    );
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();

    if ($row['call_count'] >= 5) {
        echo json_encode([
            'success' => false,
            'message' => 'API rate limit reached. You can only fetch books 5 times per 24 hours.'
        ]);
        exit();
    }

    // --- Call Google Books API ---
    $query    = $queryMap[$category];
    $apiUrl   = "https://www.googleapis.com/books/v1/volumes?q={$query}&maxResults=10";
    $response = @file_get_contents($apiUrl);

    if ($response === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to reach Google Books API. Please try again later.'
        ]);
        exit();
    }

    $data  = json_decode($response, true);
    $items = $data['items'] ?? [];

    if (empty($items)) {
        echo json_encode(['success' => false, 'message' => 'No books found for this category.']);
        exit();
    }

    // --- Insert books into DB (if not already present) ---
    $books = [];
    $insertStmt = $pdo->prepare(
        "INSERT IGNORE INTO books (title, author, category) VALUES (?, ?, ?)"
    );

    foreach ($items as $item) {
        $info   = $item['volumeInfo'] ?? [];
        $title  = isset($info['title']) ? substr($info['title'], 0, 255) : 'Unknown Title';
        $author = isset($info['authors']) ? substr(implode(', ', $info['authors']), 0, 255) : 'Unknown Author';

        $insertStmt->execute([$title, $author, $category]);
        $books[] = ['title' => $title, 'author' => $author];
    }

    // --- Log this API call ---
    $logStmt = $pdo->prepare("INSERT INTO api_calls (user_id) VALUES (?)");
    $logStmt->execute([$user_id]);

    echo json_encode(['success' => true, 'books' => $books]);

} catch (PDOException $e) {
    error_log("fetch_books error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'A database error occurred.']);
}