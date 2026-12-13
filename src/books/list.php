<?php
require_once __DIR__ . '/../config/db.php';

$search = trim((string) ($_GET['search'] ?? ''));
$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: 0;
$books = [];
$categories = [];
$dbReady = isset($pdo) && $pdo instanceof PDO;

if ($dbReady) {
    $conditions = [];
    $parameters = [];

    if ($search !== '') {
        $conditions[] = '(b.title LIKE :search_title OR b.author LIKE :search_author)';
        $parameters['search_title'] = '%' . $search . '%';
        $parameters['search_author'] = '%' . $search . '%';
    }

    if ($categoryId > 0) {
        $conditions[] = 'b.category_id = :category_id';
        $parameters['category_id'] = $categoryId;
    }

    $sql = 'SELECT b.id, b.title, b.author, b.isbn,
                   c.name AS category_name, b.year_published, b.quantity
            FROM books b
            INNER JOIN categories c ON b.category_id = c.id';
    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY b.title';

    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($parameters);
        $books = $statement->fetchAll(PDO::FETCH_ASSOC);

        $categoryStatement = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
        $categoryStatement->execute();
        $categories = $categoryStatement->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $dbError = 'Database tables are not initialized yet.';
    }
}
?>

<?php if (!$dbReady): ?>
    <p>Database connection is pending setup (<code>src/config/db.php</code>).</p>
<?php elseif (!empty($dbError)): ?>
    <p><?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="get" action="">
    <label for="search">Search title or author</label>
    <input id="search" type="search" name="search" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
        <option value="0">All categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Search</button>
    <a href="/index.php">Reset</a>
</form>

<p><?= count($books) ?> <?= count($books) === 1 ? 'book' : 'books' ?> found</p>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Year Published</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($books)): ?>
            <tr>
                <td colspan="7">No books found matching your criteria.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($book['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $book['year_published'] ?></td>
                    <td><?= (int) $book['quantity'] ?></td>
                    <td>
                        <a href="/books/edit.php?id=<?= (int) $book['id'] ?>">Edit</a>
                        <a href="/books/delete.php?id=<?= (int) $book['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>