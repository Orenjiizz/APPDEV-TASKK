<?php
require_once __DIR__ . '/../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $error = 'Category name is required.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            header("Location: /categories/index.php?msg=Category+added");
            exit;
        } catch (PDOException $e) {
            $error = 'Category already exists.';
        }
    }
}

$catStmt = $pdo->prepare("SELECT id, name FROM categories ORDER BY name ASC");
$catStmt->execute();
$categories = $catStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>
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
        <h1>Categories</h1>

        <?php if (isset($_GET['msg'])): ?>
            <p class="alert success"><?= htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="POST" action="/categories/index.php" class="filter-bar">
            <input type="text" name="name" placeholder="New category name" required>
            <button type="submit" class="btn">Add Category</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= (int) $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
