
<?php
// ============================================================================
// ASSIGNED TO: ESTORES, KATELYN SHERRELL P.
// BRANCH: feature/edit-book (Issue #6)
// TASK: Fetch existing book by ID, pre-fill edit form & category dropdown, and
//       run a PDO UPDATE prepared statement on submit.
// ============================================================================

require_once __DIR__ . '/../config/db.php';

// Check if database connection is available
if (!isset($pdo) || !($pdo instanceof PDO)) {
    die('Database connection is not available.');
}

// Get book ID from URL
$bookId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$bookId || $bookId <= 0) {
    die('Invalid book ID.');
}

$errors = [];
$success = '';
$categories = [];

// Fetch all categories for the dropdown
$categoryStatement = $pdo->prepare(
    'SELECT id, name FROM categories ORDER BY name'
);
$categoryStatement->execute();
$categories = $categoryStatement->fetchAll(PDO::FETCH_ASSOC);

// Fetch existing book information
$bookStatement = $pdo->prepare(
    'SELECT id, title, author, isbn, category_id, year_published, quantity
     FROM books
     WHERE id = :id'
);
$bookStatement->execute(['id' => $bookId]);

$book = $bookStatement->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die('Book not found.');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get submitted form values
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $categoryId = filter_var(
        $_POST['category_id'] ?? null,
        FILTER_VALIDATE_INT
    );
    $yearPublished = filter_var(
        $_POST['year_published'] ?? null,
        FILTER_VALIDATE_INT
    );
    $quantity = filter_var(
        $_POST['quantity'] ?? null,
        FILTER_VALIDATE_INT
    );

    // Server-side validation
    if ($title === '') {
        $errors[] = 'Book title is required.';
    }

    if ($author === '') {
        $errors[] = 'Author is required.';
    }

    if ($isbn === '') {
        $errors[] = 'ISBN is required.';
    }

    if (!$categoryId || $categoryId <= 0) {
        $errors[] = 'Please select a valid category.';
    }

    if (
        $yearPublished === false ||
        $yearPublished < 0
    ) {
        $errors[] = 'Please enter a valid publication year.';
    }

    if ($quantity === false || $quantity < 0) {
        $errors[] = 'Quantity must be zero or greater.';
    }

    // Check if selected category exists
    if (!$errors) {
        $checkCategory = $pdo->prepare(
            'SELECT id FROM categories WHERE id = :id'
        );
        $checkCategory->execute(['id' => $categoryId]);

        if (!$checkCategory->fetch()) {
            $errors[] = 'Selected category does not exist.';
        }
    }

    // Update book information using PDO prepared statement
    if (!$errors) {
        $updateStatement = $pdo->prepare(
            'UPDATE books
             SET title = :title,
                 author = :author,
                 isbn = :isbn,
                 category_id = :category_id,
                 year_published = :year_published,
                 quantity = :quantity
             WHERE id = :id'
        );

        $updateStatement->execute([
            'title' => $title,
            'author' => $author,
            'isbn' => $isbn,
            'category_id' => $categoryId,
            'year_published' => $yearPublished,
            'quantity' => $quantity,
            'id' => $bookId
        ]);

        // Redirect after successful update
        header('Location: list.php?updated=1');
        exit;
    }

    // Preserve submitted values if validation fails
    $book['title'] = $title;
    $book['author'] = $author;
    $book['isbn'] = $isbn;
    $book['category_id'] = $categoryId;
    $book['year_published'] = $_POST['year_published'] ?? '';
    $book['quantity'] = $_POST['quantity'] ?? '';
}
?>

<h2>Edit Book</h2>

<?php if ($errors): ?>
    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="?id=<?= (int) $bookId ?>">

    <div>
        <label for="title">Book Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </div>

    <div>
        <label for="author">Author</label>
        <input
            type="text"
            id="author"
            name="author"
            value="<?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </div>

    <div>
        <label for="isbn">ISBN</label>
        <input
            type="text"
            id="isbn"
            name="isbn"
            value="<?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </div>

    <div>
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= (int) $category['id'] ?>"
                    <?= (int) $book['category_id'] === (int) $category['id']
                        ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div>
        <label for="year_published">Year Published</label>
        <input
            type="number"
            id="year_published"
            name="year_published"
            min="0"
            value="<?= htmlspecialchars((string) $book['year_published'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </div>

    <div>
        <label for="quantity">Quantity</label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            min="0"
            value="<?= htmlspecialchars((string) $book['quantity'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </div>

    <button type="submit">Update Book</button>
    <a href="list.php">Cancel</a>
</form>
