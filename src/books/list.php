<?php
require_once __DIR__ . '/../config/db.php';

$search = trim($_GET['search'] ?? '');
$category_id = $_GET['category_id'] ?? '';

$catStmt = $pdo->prepare("SELECT id, name FROM categories ORDER BY name ASC");
$catStmt->execute();
$categories = $catStmt->fetchAll();

$sql = "SELECT books.*, categories.name AS category_name
        FROM books
        JOIN categories ON books.category_id = categories.id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (books.title LIKE ? OR books.author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category_id !== '' && ctype_digit((string) $category_id)) {
    $sql .= " AND books.category_id = ?";
    $params[] = (int) $category_id;
}

$sql .= " ORDER BY books.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book List</title>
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
        <h1>Books</h1>

        <?php if (isset($_GET['msg'])): ?>
            <p class="alert success"><?= htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="GET" action="/books/list.php" class="filter-bar">
            <input type="text" name="search" placeholder="Search title or author..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
            <select name="category_id">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((string) $category_id === (string) $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="/books/list.php" class="btn btn-secondary">Reset</a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Qty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr><td colspan="7">No books found.</td></tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($book['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $book['year_published'] ?></td>
                            <td><?= (int) $book['quantity'] ?></td>
                            <td>
                                <a href="/books/edit.php?id=<?= (int) $book['id'] ?>">Edit</a> |
                                <a href="/books/delete.php?id=<?= (int) $book['id'] ?>" class="delete-link">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>

    <script src="/assets/js/script.js"></script>
</body>
</html>
