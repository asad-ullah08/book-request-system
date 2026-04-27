<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require '../config/db.php';
require '../includes/auth.php';
requireUserLogin();

$error   = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $category   = trim(htmlspecialchars($_POST['category']   ?? ''));
    $book_title = trim(htmlspecialchars($_POST['book_title'] ?? ''));
    $user_id    = $_SESSION['user_id'];
    $username   = $_SESSION['username'];
    $email      = $_SESSION['email'];

    $allowed_cats = ['App Development', 'Mobile Development', 'AI'];

    if (empty($category) || empty($book_title)) {
        $error = "Please select a category and a book.";
    } elseif (!in_array($category, $allowed_cats)) {
        $error = "Invalid category selected.";
    } else {
        try {
            // Check for duplicate pending request
            $check = $pdo->prepare(
                "SELECT id FROM book_requests
                 WHERE user_id = ? AND book_title = ? AND status = 'pending'"
            );
            $check->execute([$user_id, $book_title]);

            if ($check->rowCount() > 0) {
                $error = "You already have a pending request for this book.";
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO book_requests (user_id, username, email, book_title, category)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([$user_id, $username, $email, $book_title, $category]);
                $success = "Your book request has been submitted successfully!";
            }
        } catch (PDOException $e) {
            error_log("Request book error: " . $e->getMessage());
            $error = "Something went wrong. Please try again.";
        }
    }
}

require '../includes/header.php';
?>
<div class="container">
    <div class="card">
        <h2>📖 Request a Book</h2>

        <?php if ($error):  ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <?php if ($success):?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

        <form method="POST" action="" id="requestForm">

            <div class="form-group">
                <label>Username</label>
                <input type="text" value="<?= htmlspecialchars($_SESSION['username']) ?>"
                       readonly style="background:#f0f0f0;">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?= htmlspecialchars($_SESSION['email']) ?>"
                       readonly style="background:#f0f0f0;">
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" id="categorySelect" required>
                    <option value="">-- Select Category --</option>
                    <option value="App Development">App Development</option>
                    <option value="Mobile Development">Mobile Development</option>
                    <option value="AI">AI</option>
                </select>
            </div>

            <!-- Loading indicator -->
            <div id="loadingMsg" style="display:none; color:#555; font-size:14px; margin-bottom:12px;">
                ⏳ Fetching books from Google Books API...
            </div>

            <!-- Rate limit warning -->
            <div id="rateLimitMsg" class="alert alert-error" style="display:none;"></div>

            <div class="form-group" id="bookTitleGroup" style="display:none;">
                <label>Book Title</label>
                <select name="book_title" id="bookTitleSelect" required>
                    <option value="">-- Select Book --</option>
                </select>
            </div>

            <button type="submit" name="submit_request" id="submitBtn"
                    class="btn btn-primary" style="display:none; width:100%">
                Submit Request
            </button>
        </form>
    </div>
</div>

<script>
// When category changes, fetch books via API
document.getElementById('categorySelect').addEventListener('change', function () {
    const category = this.value;
    const loading       = document.getElementById('loadingMsg');
    const rateLimit     = document.getElementById('rateLimitMsg');
    const bookGroup     = document.getElementById('bookTitleGroup');
    const bookSelect    = document.getElementById('bookTitleSelect');
    const submitBtn     = document.getElementById('submitBtn');

    // Reset UI
    bookGroup.style.display  = 'none';
    submitBtn.style.display  = 'none';
    rateLimit.style.display  = 'none';
    bookSelect.innerHTML     = '<option value="">-- Select Book --</option>';

    if (!category) return;

    // Show loading
    loading.style.display = 'block';

    // Send FormData POST to fetch_books handler
    const formData = new FormData();
    formData.append('category', category);

    fetch('/book-request-system/api/fetch_books.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        loading.style.display = 'none';

        if (!data.success) {
            rateLimit.textContent   = data.message;
            rateLimit.style.display = 'block';
            return;
        }

        // Populate book dropdown
        data.books.forEach(book => {
            const option = document.createElement('option');
            option.value       = book.title;
            option.textContent = book.title + ' — ' + book.author;
            bookSelect.appendChild(option);
        });

        bookGroup.style.display = 'block';
        submitBtn.style.display = 'block';
    })
    .catch(() => {
        loading.style.display   = 'none';
        rateLimit.textContent   = 'Failed to fetch books. Please try again.';
        rateLimit.style.display = 'block';
    });
});
</script>

<?php require '../includes/footer.php'; ?>