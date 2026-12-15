<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    if ($id !== '' && ctype_digit((string) $id)) {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([(int) $id]);
    }
    header("Location: /books/list.php?msg=Book+deleted+successfully");
    exit;
}

$id = $_GET['id'] ?? '';
if ($id === '' || !ctype_digit((string) $id)) {
    header("Location: /books/list.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([(int) $id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: /books/list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Book</title>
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
        <h1>Delete Book</h1>
        <p>Are you sure you want to delete <strong><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></strong> by <?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?>?</p>

        <form method="POST" action="/books/delete.php">
            <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
            <a href="/books/list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
</body>
</html>
