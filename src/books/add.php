<?php
require_once __DIR__ . '/../config/db.php';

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
            $stmt = $pdo->prepare("INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $author, $isbn, (int) $category_id, (int) $year, (int) $quantity]);
            header("Location: /books/list.php?msg=Book+added+successfully");
            exit;
        } catch (PDOException $e) {
            $error = 'Could not add book (ISBN may already exist).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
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
        <h1>Add Book</h1>

        <?php if ($error): ?>
            <p class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="POST" action="/books/add.php" class="form-box">
            <label>Title</label>
            <input type="text" name="title" required>

            <label>Author</label>
            <input type="text" name="author" required>

            <label>ISBN</label>
            <input type="text" name="isbn" required>

            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>"><?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>

            <label>Year Published</label>
            <input type="number" name="year_published" value="<?= date('Y') ?>" required>

            <label>Quantity</label>
            <input type="number" name="quantity" value="1" min="0" required>

            <button type="submit" class="btn">Save Book</button>
            <a href="/books/list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
</body>
</html>
