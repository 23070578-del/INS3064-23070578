
<?php
// Week 10 Exercise - PHP with MySQL

$host = 'localhost';
$dbname = 'store_db';
$username = 'root';
$password = '';

$message = '';
$messageType = 'success';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';

        if ($action === 'add' || $action === 'edit') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? '';
            $stock = $_POST['stock'] ?? '';
            $category = trim($_POST['category'] ?? '');

            if ($name === '' || $price === '' || $stock === '') {
                throw new Exception('Please fill in all required fields.');
            }

            if (!is_numeric($price) || $price < 0) {
                throw new Exception('Price must be a valid non-negative number.');
            }

            if (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
                throw new Exception('Stock must be a non-negative integer.');
            }

            if ($action === 'add') {
                $sql = "INSERT INTO products
                        (name, description, price, stock, category)
                        VALUES (:name, :description, :price, :stock, :category)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'category' => $category
                ]);

                $message = 'Product added successfully!';
            } else {
                $id = (int)($_POST['id'] ?? 0);

                $sql = "UPDATE products
                        SET name = :name,
                            description = :description,
                            price = :price,
                            stock = :stock,
                            category = :category
                        WHERE id = :id";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'category' => $category,
                    'id' => $id
                ]);

                $message = 'Product updated successfully!';
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);

            $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
            $stmt->execute(['id' => $id]);

            $message = 'Product deleted successfully!';
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = 'error';
    }

    if ($messageType === 'success') {
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?message=' . urlencode($message));
        exit;
    }
}

if (isset($_GET['message'])) {
    $message = $_GET['message'];
}

// Search
$search = trim($_GET['search'] ?? '');

// Pagination
$perPage = 5;
$page = max(1, (int)($_GET['page'] ?? 1));

$countSql = "SELECT COUNT(*) FROM products WHERE
             name LIKE :search OR category LIKE :search";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute(['search' => "%$search%"]);
$totalProducts = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalProducts / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Read products
$sql = "SELECT * FROM products
        WHERE name LIKE :search OR category LIKE :search
        ORDER BY id DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$products = $stmt->fetchAll();

// Product being edited
$editProduct = null;

if (isset($_GET['edit'])) {
    $editStmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $editStmt->execute(['id' => (int)$_GET['edit']]);
    $editProduct = $editStmt->fetch();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 10 - Product Management</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #f3f6fb;
            color: #263247;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #183b66;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            padding: 24px;
            margin-bottom: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        h2 {
            margin-top: 0;
            color: #234b78;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d5dce7;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 75px;
            resize: vertical;
        }

        button, .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            color: white;
            background: #2563eb;
        }

        .btn-edit {
            background: #e99b22;
        }

        .btn-delete {
            background: #dc4545;
        }

        .btn-cancel {
            background: #64748b;
        }

        .message {
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 7px;
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .search-form input {
            flex: 1;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e5eaf1;
            text-align: left;
        }

        th {
            background: #edf3fa;
            color: #234b78;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .pagination {
            display: flex;
            gap: 8px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination a {
            padding: 8px 12px;
            border-radius: 6px;
            background: #e5eaf1;
            color: #263247;
            text-decoration: none;
        }

        .pagination a.active {
            background: #2563eb;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Product Management System</h1>
    <p class="subtitle">INS3064 - Week 10 Exercise: PHP with MySQL</p>

    <?php if ($message): ?>
        <div class="message <?= $messageType === 'error' ? 'error' : '' ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <section class="panel">
        <h2><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h2>

        <form method="POST">
            <input type="hidden" name="action"
                   value="<?= $editProduct ? 'edit' : 'add' ?>">

            <?php if ($editProduct): ?>
                <input type="hidden" name="id"
                       value="<?= e($editProduct['id']) ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div>
                    <label>Product Name *</label>
                    <input type="text" name="name" required
                           value="<?= e($editProduct['name'] ?? '') ?>">
                </div>

                <div>
                    <label>Category</label>
                    <input type="text" name="category"
                           value="<?= e($editProduct['category'] ?? '') ?>">
                </div>

                <div>
                    <label>Price *</label>
                    <input type="number" name="price" min="0"
                           step="0.01" required
                           value="<?= e($editProduct['price'] ?? '') ?>">
                </div>

                <div>
                    <label>Stock *</label>
                    <input type="number" name="stock" min="0"
                           required
                           value="<?= e($editProduct['stock'] ?? '0') ?>">
                </div>

                <div class="full">
                    <label>Description</label>
                    <textarea name="description"><?= e($editProduct['description'] ?? '') ?></textarea>
                </div>

                <div class="full">
                    <button type="submit">
                        <?= $editProduct ? 'Update Product' : 'Add Product' ?>
                    </button>

                    <?php if ($editProduct): ?>
                        <a class="btn btn-cancel" href="<?= e(strtok($_SERVER['REQUEST_URI'], '?')) ?>">
                            Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Product List</h2>

        <form method="GET" class="search-form">
            <input type="text" name="search"
                   placeholder="Search by product name or category..."
                   value="<?= e($search) ?>">
            <button type="submit">Search</button>
            <a class="btn btn-cancel" href="<?= e(strtok($_SERVER['REQUEST_URI'], '?')) ?>">
                Reset
            </a>
        </form>

        <p>
            Total products found: <strong><?= $totalProducts ?></strong>
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($products): ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= e($product['id']) ?></td>
                            <td><?= e($product['name']) ?></td>
                            <td><?= e($product['category']) ?></td>
                            <td>$<?= number_format((float)$product['price'], 2) ?></td>
                            <td><?= e($product['stock']) ?></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-edit"
                                       href="?edit=<?= e($product['id']) ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id"
                                               value="<?= e($product['id']) ?>">
                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty">
                            No products found.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="<?= $i === $page ? 'active' : '' ?>"
                   href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </section>

</div>
</body>
</html>
