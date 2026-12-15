<?php
require_once __DIR__ . '/../config/db.php';

$id = $_GET['id'] ?? $_POST['id'] ?? '';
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

$catStmt = $pdo->prepare("SELECT id, name FROM categories ORDER BY name ASC");
$catStmt->execute();
$categories = $catStmt->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $year = $_POST['year_published'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    if ($title === '' || $author === '' || $isbn === '' || $category_id === '' || $year === '' || $quantity === '') {
        $error = 'All fields are required.';
    } elseif (!ctype_digit((string) $category_id) || !ctype_digit((string) $year) || !ctype_digit((string) $quantity)) {
        $error = 'Invalid numeric input provided.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, category_id = ?, year_published = ?, quantity = ? WHERE id = ?");
            $stmt->execute([$title, $author, $isbn, (int) $category_id, (int) $year, (int) $quantity, (int) $id]);
            header("Location: /books/list.php?msg=Book+updated+successfully");
            exit;
        } catch (PDOException $e) {
            $error = 'Could not update book (ISBN may already exist).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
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
        <h1>Edit Book</h1>

        <?php if ($error): ?>
            <p class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="POST" action="/books/edit.php?id=<?= (int) $book['id'] ?>" class="form-box">
            <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">

            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label>Author</label>
            <input type="text" name="author" value="<?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label>ISBN</label>
            <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label>Category</label>
            <select name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((int) $book['category_id'] === (int) $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Year Published</label>
            <input type="number" name="year_published" value="<?= (int) $book['year_published'] ?>" required>

            <label>Quantity</label>
            <input type="number" name="quantity" value="<?= (int) $book['quantity'] ?>" min="0" required>

            <button type="submit" class="btn">Update Book</button>
            <a href="/books/list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
</body>
</html>
