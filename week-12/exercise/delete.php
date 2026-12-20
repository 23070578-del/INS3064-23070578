<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
if ($id === false || $id === null) {
    set_flash('error', 'Choose a valid product to delete.');
    redirect_to('index.php');
}

$productStatement = $pdo->prepare(
    'SELECT p.id, p.name, p.category_id, p.price, p.stock, p.description, p.image,
            c.name AS category_name
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.id = :id'
);
$productStatement->execute(['id' => $id]);
$product = $productStatement->fetch();
if ($product === false) {
    set_flash('error', 'Product not found.');
    redirect_to('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    try {
        $deleteStatement = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $deleteStatement->execute(['id' => $id]);
    } catch (PDOException $exception) {
        error_log('Exercise 12 product deletion failed: ' . $exception->getMessage());
        set_flash('error', 'The product could not be deleted. Please try again.');
        redirect_to('index.php');
    }

    if ($deleteStatement->rowCount() === 0) {
        set_flash('error', 'Product not found.');
        redirect_to('index.php');
    }

    if (!delete_product_image($product['image'])) {
        set_flash('error', 'Product deleted, but its image could not be removed.');
        redirect_to('index.php');
    }
    set_flash('success', 'Product deleted successfully.');
    redirect_to('index.php');
}

$imageName = safe_product_image_name($product['image']);
$pageTitle = 'Confirm Delete';
$activePage = 'products';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Inventory workspace / Products</p>
        <h1>Delete Product</h1>
        <p class="page-description">Review the product before confirming its deletion.</p>
    </div>
    <a class="button button--secondary" href="index.php">Back to Products</a>
</section>

<section class="panel confirmation-panel">
    <div class="confirmation-product">
        <?php if ($imageName !== null): ?>
            <img class="confirmation-image" src="uploads/<?= e($imageName) ?>" alt="<?= e($product['name']) ?>">
        <?php else: ?>
            <span class="confirmation-image confirmation-image--empty" aria-hidden="true">P</span>
        <?php endif; ?>
        <div>
            <h2><?= e($product['name']) ?></h2>
            <p><?= e($product['category_name']) ?> · <?= number_format((float) $product['price'], 2) ?></p>
        </div>
    </div>
    <p class="confirmation-warning">This action cannot be undone. The product and its uploaded image will be removed.</p>
    <form method="post" action="delete.php?id=<?= e($product['id']) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <div class="form-actions">
            <button class="button button--danger" type="submit">Confirm Delete</button>
            <a class="button button--ghost" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
