<?php
// ============================================================================
// ASSIGNED TO: DELGRA, MARK DOMINIC N.
// BRANCH: feature/categories (Issue #3)
// TASK: Build Manage Categories page (form to add a category + table listing
//       all categories) using PDO prepared statements.
// ============================================================================

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

$name = '';
$error = '';
$success = '';

// Handle Add Category form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));

    if ($name === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($name) > 100) {
        $error = 'Category name must not exceed 100 characters.';
    } else {
        try {
            $insertStmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
            $insertStmt->execute([':name' => $name]);

            $success = "Category \"{$name}\" added successfully.";
            $name = ''; // Clear input after successful insert
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'That category already exists.';
            } else {
                error_log('Add category error: ' . $e->getMessage());
                $error = 'Could not save category. Please try again.';
            }
        }
    }
}

// Fetch all categories with the count of books in each
$listSql = 'SELECT c.id, c.name, COUNT(b.id) AS book_count
            FROM categories c
            LEFT JOIN books b ON b.category_id = c.id
            GROUP BY c.id, c.name
            ORDER BY c.name ASC';

$listStmt = $pdo->prepare($listSql);
$listStmt->execute();
$categories = $listStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Book Management System</title>
</head>
<body>
    <h1>Manage Categories</h1>
    <p><a href="../index.php">&larr; Back to Home</a></p>

    <?php if ($error !== ''): ?>
        <p style="color: #b91c1c; font-weight: bold;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <p style="color: #15803d; font-weight: bold;">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <!-- Add Category Form -->
    <section>
        <h2>Add a New Category</h2>
        <form method="POST" action="">
            <label for="name">Category Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                placeholder="e.g., Fantasy, Biography"
                required
                value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            >
            <button type="submit">Add Category</button>
        </form>
    </section>

    <hr>

    <!-- List All Categories Table -->
    <section>
        <h2>All Categories (<?= count($categories) ?>)</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Books Count</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="3">No categories found. Add one above!</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= (int) $category['id'] ?></td>
                            <td><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $category['book_count'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</body>
</html>