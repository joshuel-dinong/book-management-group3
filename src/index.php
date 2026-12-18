<?php
// ============================================================================
// ASSIGNED TO: DINONG, JOSHUEL M. (Project Lead)
// BRANCH: feature/list-search-books (Issue #5)
// TASK: Main dashboard entry point — load navigation bar, flash status alerts,
//       and include `books/list.php`.
// ============================================================================

$pageTitle = 'Book Management System - Group 3';
$headerPath = __DIR__ . '/includes/header.php';
$footerPath = __DIR__ . '/includes/footer.php';

// Map allowed GET status parameters to user-friendly flash messages
$statusMessages = [
    'added'   => 'Book added successfully.',
    'updated' => 'Book updated successfully.',
    'deleted' => 'Book deleted successfully.',
];
$statusKey = (string) ($_GET['status'] ?? '');
$flashMessage = $statusMessages[$statusKey] ?? '';

// Use shared header once UI styling branch is merged; fallback to standalone HTML meanwhile
if (file_exists($headerPath) && filesize($headerPath) > 350) {
    require_once $headerPath;
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <h1>Book Management System - Version A</h1>
        <nav>
            <a href="/index.php">All Books</a> |
            <a href="/books/add.php">Add Book</a> |
            <a href="/categories/index.php">Categories</a>
        </nav>
    </header>
    <main>
<?php } ?>

        <section>
            <h2>Book Catalog</h2>

            <!-- Display flash status alert after Add, Edit, or Delete redirects -->
            <?php if ($flashMessage !== ''): ?>
                <p role="status"><strong><?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?></strong></p>
            <?php endif; ?>

            <?php
            // Include the book search, category filter, and catalog table
            require __DIR__ . '/books/list.php';
            ?>
        </section>

<?php
// Use shared footer once UI styling branch is merged; fallback to standalone closing tags meanwhile
if (file_exists($footerPath) && filesize($footerPath) > 350) {
    require_once $footerPath;
} else {
?>
    </main>
    <script src="/assets/js/app.js"></script>
</body>
</html>
<?php } ?>