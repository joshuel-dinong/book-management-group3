<?php
// ============================================================================
// ASSIGNED TO: ESTORES, KATELYN SHERRELL P.
// BRANCH: feature/edit-book (Issue #6)
// TASK: Fetch existing book by ID, pre-fill edit form & category dropdown, and
//       run a PDO UPDATE prepared statement on submit.
// ============================================================================

require_once __DIR__ . '/../config/db.php';

if (!isset($pdo) || !($pdo instanceof PDO)) {
    die('Database connection is not available.');
}

$bookId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$bookId || $bookId <= 0) {
    die('Invalid book ID.');
}

$errors = [];
$categories = [];

try {
    // Fetch categories using a prepared statement.
    $categoryStatement = $pdo->prepare(
        'SELECT id, name FROM categories ORDER BY name'
    );
    $categoryStatement->execute();
    $categories = $categoryStatement->fetchAll(PDO::FETCH_ASSOC);

    // Fetch the existing book.
    $bookStatement = $pdo->prepare(
        'SELECT id, title, author, isbn, category_id,
                year_published, quantity
         FROM books
         WHERE id = :id'
    );

    $bookStatement->execute(['id' => $bookId]);
    $book = $bookStatement->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('Edit Book fetch error: ' . $e->getMessage());
    die('Unable to load book information.');
}

if (!$book) {
    die('Book not found.');
}

// Process the submitted form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $author = trim((string) ($_POST['author'] ?? ''));
    $isbn = trim((string) ($_POST['isbn'] ?? ''));

    $categoryId = filter_var(
        $_POST['category_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $yearPublished = filter_var(
        $_POST['year_published'] ?? '',
        FILTER_VALIDATE_INT
    );

    $quantity = filter_var(
        $_POST['quantity'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Validate title.
    if ($title === '' || strlen($title) > 255) {
        $errors[] = 'Book title is required and must not exceed 255 characters.';
    }

    // Validate author.
    if ($author === '' || strlen($author) > 255) {
        $errors[] = 'Author is required and must not exceed 255 characters.';
    }

    // Validate ISBN.
    if ($isbn === '' || strlen($isbn) > 20) {
        $errors[] = 'Please enter a valid ISBN (maximum 20 characters).';
    }

    // Validate category.
    if ($categoryId === false || $categoryId <= 0) {
        $errors[] = 'Please select a valid category.';
    }

    // Validate publication year (SMALLINT UNSIGNED).
    if (
        $yearPublished === false ||
        $yearPublished < 0 ||
        $yearPublished > 65535
    ) {
        $errors[] = 'Please enter a valid publication year.';
    }

    // Validate quantity (INT UNSIGNED).
    if (
        $quantity === false ||
        $quantity < 0 ||
        $quantity > 4294967295
    ) {
        $errors[] = 'Quantity must be between 0 and 4294967295.';
    }

    // Check whether the selected category exists.
    if (!$errors) {
        $categoryCheck = $pdo->prepare(
            'SELECT id FROM categories WHERE id = :id'
        );

        $categoryCheck->execute(['id' => $categoryId]);

        if (!$categoryCheck->fetch(PDO::FETCH_ASSOC)) {
            $errors[] = 'Selected category does not exist.';
        }
    }

    // Check for duplicate ISBN, excluding the current book.
    if (!$errors) {
        $isbnCheck = $pdo->prepare(
            'SELECT id
             FROM books
             WHERE isbn = :isbn AND id != :id'
        );

        $isbnCheck->execute([
            'isbn' => $isbn,
            'id' => $bookId
        ]);

        if ($isbnCheck->fetch(PDO::FETCH_ASSOC)) {
            $errors[] = 'This ISBN is already assigned to another book.';
        }
    }

    // Update the existing book.
    if (!$errors) {
        try {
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

            header('Location: list.php?updated=1');
            exit;

        } catch (PDOException $e) {
            error_log('Edit Book update error: ' . $e->getMessage());
            $errors[] = 'Unable to update book. Please try again.';
        }
    }

    // Preserve submitted values if validation fails.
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
            maxlength="255"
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
            maxlength="255"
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
            maxlength="20"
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
                    <?= (int) $book['category_id'] === (int) $category['id'] ? 'selected' : '' ?>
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
            max="65535"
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
            max="4294967295"
            value="<?= htmlspecialchars((string) $book['quantity'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </div>

    <button type="submit">Update Book</button>
    <a href="list.php">Cancel</a>
</form>
