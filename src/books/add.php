<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];
$success = '';

$title = '';
$author = '';
$isbn = '';
$categoryId = '';
$yearPublished = '';
$quantity = '1';

// Load categories for dropdown using a prepared statement
$catStmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name ASC');
$catStmt->execute();
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string)($_POST['title'] ?? ''));
    $author = trim((string)($_POST['author'] ?? ''));
    $isbn = trim((string)($_POST['isbn'] ?? ''));
    $categoryId = trim((string)($_POST['category_id'] ?? ''));
    $yearPublished = trim((string)($_POST['year_published'] ?? ''));
    $quantity = trim((string)($_POST['quantity'] ?? ''));

    $currentYear = (int)date('Y');

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($author === '') {
        $errors[] = 'Author is required.';
    }
    if ($isbn === '' || strlen($isbn) > 20) {
        $errors[] = 'ISBN is required and must be 20 characters or fewer.';
    }
    if (!ctype_digit($categoryId) || (int)$categoryId <= 0) {
        $errors[] = 'Please select a valid category.';
    }
    if (!ctype_digit($yearPublished) || (int)$yearPublished < 1000 || (int)$yearPublished > $currentYear + 1) {
        $errors[] = 'Enter a valid year published.';
    }
    if (!ctype_digit($quantity) || (int)$quantity < 1) {
        $errors[] = 'Quantity must be at least 1.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $title,
                $author,
                $isbn,
                (int)$categoryId,
                (int)$yearPublished,
                (int)$quantity,
            ]);

            $success = 'Book added successfully.';
            $title = '';
            $author = '';
            $isbn = '';
            $categoryId = '';
            $yearPublished = '';
            $quantity = '1';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'A book with that ISBN already exists (or the selected category is invalid).';
            } else {
                $errors[] = 'Database error while saving the book. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book — Book Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav>
        <a href="../index.php">Dashboard</a>
        <a href="list.php">Books</a>
        <a href="add.php">Add Book</a>
        <a href="../categories/index.php">Categories</a>
    </nav>

    <div class="container">
        <h1>Add New Book</h1>

        <?php if ($success !== ''): ?>
            <div class="alert success">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                <a href="list.php">View book list</a>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add.php" class="form-box">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="255" required
                   value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">

            <label for="author">Author</label>
            <input type="text" id="author" name="author" maxlength="255" required
                   value="<?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8') ?>">

            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" maxlength="20" required
                   value="<?= htmlspecialchars($isbn, ENT_QUOTES, 'UTF-8') ?>">

            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"
                        <?= ($categoryId === (string)$cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="year_published">Year Published</label>
            <input type="number" id="year_published" name="year_published" min="1000" max="<?= (int)date('Y') + 1 ?>" required
                   value="<?= htmlspecialchars($yearPublished, ENT_QUOTES, 'UTF-8') ?>">

            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="1" required
                   value="<?= htmlspecialchars($quantity, ENT_QUOTES, 'UTF-8') ?>">

            <button type="submit" class="btn">Save Book</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>