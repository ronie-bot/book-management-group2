<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/db.php';

// Generate a CSRF token for form protection.
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Escape output before displaying it in HTML.
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Save a message and redirect after form submission.
function redirectWithMessage(string $type, string $message): never
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];

    header('Location: index.php');
    exit;
}

// Process submitted forms.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        redirectWithMessage('error', 'Invalid form request. Please try again.');
    }

    $action = is_string($_POST['action'] ?? null)
        ? $_POST['action']
        : '';

    try {

        // ADD CATEGORY
        if ($action === 'add') {

            $rawName = $_POST['name'] ?? '';
            $name = is_string($rawName) ? trim($rawName) : '';

            if ($name === '' || mb_strlen($name) > 100) {
                redirectWithMessage(
                    'error',
                    'Category name is required and must not exceed 100 characters.'
                );
            }

            $stmt = $pdo->prepare(
                'INSERT INTO categories (name) VALUES (:name)'
            );

            $stmt->execute([
                'name' => $name
            ]);

            redirectWithMessage(
                'success',
                'Category added successfully.'
            );
        }

        // UPDATE CATEGORY
        elseif ($action === 'update') {

            $id = filter_var(
                $_POST['id'] ?? '',
                FILTER_VALIDATE_INT
            );

            $rawName = $_POST['name'] ?? '';
            $name = is_string($rawName) ? trim($rawName) : '';

            if ($id === false || $id < 1) {
                redirectWithMessage('error', 'Invalid category ID.');
            }

            if ($name === '' || mb_strlen($name) > 100) {
                redirectWithMessage(
                    'error',
                    'Category name is required and must not exceed 100 characters.'
                );
            }

            $stmt = $pdo->prepare(
                'UPDATE categories SET name = :name WHERE id = :id'
            );

            $stmt->execute([
                'name' => $name,
                'id' => $id
            ]);

            // Check whether the category exists if nothing changed.
            if ($stmt->rowCount() === 0) {

                $check = $pdo->prepare(
                    'SELECT id FROM categories WHERE id = :id'
                );

                $check->execute([
                    'id' => $id
                ]);

                if (!$check->fetch()) {
                    redirectWithMessage('error', 'Category not found.');
                }
            }

            redirectWithMessage(
                'success',
                'Category updated successfully.'
            );
        }

        // DELETE CATEGORY
        elseif ($action === 'delete') {

            $id = filter_var(
                $_POST['id'] ?? '',
                FILTER_VALIDATE_INT
            );

            if ($id === false || $id < 1) {
                redirectWithMessage('error', 'Invalid category ID.');
            }

            $stmt = $pdo->prepare(
                'DELETE FROM categories WHERE id = :id'
            );

            $stmt->execute([
                'id' => $id
            ]);

            if ($stmt->rowCount() === 0) {
                redirectWithMessage('error', 'Category not found.');
            }

            redirectWithMessage(
                'success',
                'Category deleted successfully.'
            );
        }

        else {
            redirectWithMessage('error', 'Invalid action.');
        }

    } catch (PDOException $exception) {

        error_log('Category operation failed: ' . $exception->getMessage());

        // Handle duplicate names and foreign-key restrictions.
        if ($exception->getCode() === '23000') {

            if ($action === 'delete') {
                redirectWithMessage(
                    'error',
                    'Cannot delete this category because books are assigned to it.'
                );
            }

            redirectWithMessage(
                'error',
                'This category name already exists.'
            );
        }

        redirectWithMessage(
            'error',
            'Something went wrong while processing your category.'
        );
    }
}

// Retrieve the latest status message.
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Retrieve all categories and their associated book counts.
$stmt = $pdo->query(
    'SELECT
        c.id,
        c.name,
        (
            SELECT COUNT(*)
            FROM books AS b
            WHERE b.category_id = c.id
        ) AS book_count
     FROM categories AS c
     ORDER BY c.name ASC'
);

$categories = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Categories | Book Management System</title>
</head>

<body>

    <main>

        <h1>Manage Categories</h1>

        <p>Organize and manage the categories of your library books.</p>

        <?php if ($flash): ?>
            <p role="status">
                <?= escape((string) $flash['message']) ?>
            </p>
        <?php endif; ?>

        <section>

            <h2>Add New Category</h2>

            <form method="POST" action="index.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escape($_SESSION['csrf_token']) ?>"
                >

                <input
                    type="hidden"
                    name="action"
                    value="add"
                >

                <label for="category-name">Category Name</label>

                <input
                    type="text"
                    id="category-name"
                    name="name"
                    maxlength="100"
                    placeholder="Enter category name"
                    required
                >

                <button type="submit">Add Category</button>

            </form>

        </section>

        <section>

            <h2>Category List</h2>

            <p>
                Total Categories: <?= count($categories) ?>
            </p>

            <?php if (empty($categories)): ?>

                <p>No categories have been added yet.</p>

            <?php else: ?>

                <table border="1" cellpadding="10">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Books</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($categories as $category): ?>

                            <tr>

                                <td>
                                    <?= (int) $category['id'] ?>
                                </td>

                                <td>

                                    <form method="POST" action="index.php">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= escape($_SESSION['csrf_token']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="update"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $category['id'] ?>"
                                        >

                                        <input
                                            type="text"
                                            name="name"
                                            value="<?= escape((string) $category['name']) ?>"
                                            maxlength="100"
                                            required
                                        >

                                        <button type="submit">
                                            Save Changes
                                        </button>

                                    </form>

                                </td>

                                <td>
                                    <?= (int) $category['book_count'] ?>
                                </td>

                                <td>

                                    <form method="POST" action="index.php">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= escape($_SESSION['csrf_token']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $category['id'] ?>"
                                        >

                                        <button type="submit">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>
