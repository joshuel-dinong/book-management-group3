<?php
// ============================================================================
// ASSIGNED TO: EVANGELISTA, WILM AAROS A.
// BRANCH: feature/delete-book (Issue #7)
// TASK: Delete a book by ID using a PDO DELETE prepared statement after user
//       confirmation, then redirect back to `index.php`.
// ============================================================================
require_once __DIR__ . '/../config/db.php';

$redirectTo = '/books/index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
header('Location: ' . $redirectTo);
exit;