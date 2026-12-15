<?php
require_once __DIR__ . '/config/db.php';

$bookStmt = $pdo->prepare("SELECT COUNT(*) FROM books");
$bookStmt->execute();
$totalBooks = $bookStmt->fetchColumn();

$catStmt = $pdo->prepare("SELECT COUNT(*) FROM categories");
$catStmt->execute();
$totalCategories = $catStmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <nav>
        <a href="/index.php">Home</a>
        <a href="/books/list.php">Books</a>
        <a href="/books/add.php">Add Book</a>
        <a href="/categories/index.php">Categories</a>
    </nav>

    <main class="container">
        <h1>Book Management System</h1>
        <p>Manage library books and categories.</p>

        <div class="summary">
            <p><strong>Total Books:</strong> <?= (int) $totalBooks ?></p>
            <p><strong>Total Categories:</strong> <?= (int) $totalCategories ?></p>
        </div>

        <p>
            <a href="/books/list.php" class="btn">View Books</a>
            <a href="/books/add.php" class="btn">Add New Book</a>
        </p>
    </main>
</body>
</html>
