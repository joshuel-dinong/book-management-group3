<?php
$old = [
    'title' => '', 'author' => '', 'isbn' => '',
    'category_id' => '', 'year_published' => '', 'quantity' => '',
];
$errors = [];

require_once __DIR__ . '/../config/db.php';
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $value) {
        $old[$field] = trim((string) ($_POST[$field] ?? ''));
        if ($old[$field] === '') {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        }
    }

    if ($old['year_published'] !== '' && filter_var($old['year_published'], FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => (int) date('Y')]]) === false) {
        $errors[] = 'Enter a valid year published.';
    }

    if ($old['quantity'] !== '' && filter_var($old['quantity'], FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]) === false) {
        $errors[] = 'Quantity must be 0 or higher.';
    }

    $isbn = str_replace(['-', ' '], '', $old['isbn']);
    if ($old['isbn'] !== '' && !preg_match('/^(\d{9}[\dXx]|\d{13})$/', $isbn)) {
        $errors[] = 'ISBN must be 10 or 13 characters.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                 VALUES (:title, :author, :isbn, :category_id, :year_published, :quantity)'
            );
            $stmt->execute([
                ':title' => $old['title'],
                ':author' => $old['author'],
                ':isbn' => $isbn,
                ':category_id' => (int) $old['category_id'],
                ':year_published' => (int) $old['year_published'],
                ':quantity' => (int) $old['quantity'],
            ]);
            header('Location: /index.php?status=added');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'A book with this ISBN already exists.';
            } else {
                $errors[] = 'Could not save the book. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <h1>Add Book</h1>
    <p><a href="/index.php">Back to All Books</a></p>
<?php foreach ($errors as $error): ?>
        <p role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>
    <form method="post" action="">
        <p><label>Title <input type="text" name="title" value="<?= htmlspecialchars($old['title']) ?>" required></label></p>
        <p><label>Author <input type="text" name="author" value="<?= htmlspecialchars($old['author']) ?>" required></label></p>
        <p><label>ISBN <input type="text" name="isbn" value="<?= htmlspecialchars($old['isbn']) ?>" required></label></p>
        <p><label>Category
            <select name="category_id" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= $old['category_id'] === (string) $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>
        <p><label>Year Published <input type="number" name="year_published" value="<?= htmlspecialchars($old['year_published']) ?>" required></label></p>
        <p><label>Quantity <input type="number" name="quantity" min="0" value="<?= htmlspecialchars($old['quantity']) ?>" required></label></p>
        <button type="submit">Add Book</button>
    </form>
</body>
</html>