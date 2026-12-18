<?php
// ============================================================================
// ASSIGNED TO: EVANGELISTA, WILM AAROS A. & DINONG, JOSHUEL M.
// BRANCH: feature/ui-styling (Issue #7)
// TASK: Shared HTML <head>, stylesheet link (`/assets/css/style.css`), and
//       navigation bar (All Books, Add Book, Categories).
// ============================================================================
$pageTitle = $pageTitle ?? 'Book Management System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="/index.php" class="brand">Book Management</a>
        <div class="nav-links">
            <a href="/books/index.php">All Books</a>
            <a href="/books/add.php">Add Book</a>
            <a href="/categories/index.php">Categories</a>
        </div>
    </nav>
    <main class="container">