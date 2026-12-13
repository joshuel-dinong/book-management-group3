<?php
require_once __DIR__ . '/../config/db.php';

// THIS ERROR WILL BE GONE AFTER (DELGRA) SET UP THE DATABASE CONNECTION IN `config/db.php` AND CREATE THE `books` AND `categories` TABLES.
$statement = $pdo->prepare(
    'SELECT books.id, books.title, books.author, books.isbn,
            categories.name AS category_name, books.year_published, books.quantity
     FROM books
     INNER JOIN categories ON books.category_id = categories.id
     ORDER BY books.title'
);
$statement->execute();
$books = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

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
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($book['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int) $book['year_published'] ?></td>
                <td><?= (int) $book['quantity'] ?></td>
                <td></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
