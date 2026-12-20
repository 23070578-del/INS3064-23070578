<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$productStatement = $pdo->prepare(
    'SELECT p.id, p.name, p.category_id, p.price, p.stock, p.image, p.created_at,
            c.name AS category_name
     FROM products p
     JOIN categories c ON c.id = p.category_id
     ORDER BY p.id DESC'
);
$productStatement->execute();
$products = $productStatement->fetchAll();

$countStatement = $pdo->prepare('SELECT COUNT(*) FROM products');
$countStatement->execute();
$totalProducts = (int) $countStatement->fetchColumn();

$pageTitle = 'Products';
$activePage = 'products';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Inventory workspace</p>
        <h1>Products</h1>
        <p class="page-description">Manage product details, pricing, and stock levels.</p>
    </div>
    <a class="button button--primary" href="create.php"><span aria-hidden="true">+</span> Add New Product</a>
</section>

<section class="panel" aria-labelledby="product-list-heading">
    <div class="panel-heading">
        <div>
            <h2 id="product-list-heading">Product inventory</h2>
            <p><?= number_format($totalProducts) ?> product<?= $totalProducts === 1 ? '' : 's' ?> total</p>
        </div>
        <span class="count-badge"><?= number_format($totalProducts) ?> total</span>
    </div>

    <?php if ($products === []): ?>
        <div class="empty-state">
            <span class="empty-icon" aria-hidden="true">P</span>
            <h3>No products yet</h3>
            <p>Add your first product to start managing inventory.</p>
            <a class="button button--primary" href="create.php">Add New Product</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="product-table">
                <thead>
                    <tr>
                        <th scope="col">Image</th>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php $imageName = safe_product_image_name($product['image']); ?>
                        <tr>
                            <td>
                                <?php if ($imageName !== null): ?>
                                    <img class="product-thumbnail"
                                         src="uploads/<?= e($imageName) ?>"
                                         alt="<?= e($product['name']) ?>">
                                <?php else: ?>
                                    <span class="product-thumbnail product-thumbnail--empty"
                                          aria-label="No image">—</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="id-badge">#<?= e($product['id']) ?></span></td>
                            <td class="product-name"><?= e($product['name']) ?></td>
                            <td><span class="category-pill"><?= e($product['category_name']) ?></span></td>
                            <td class="price-cell"><?= number_format((float) $product['price'], 2) ?></td>
                            <td>
                                <span class="stock-badge <?= (int) $product['stock'] < 10 ? 'stock-badge--low' : '' ?>">
                                    <?= e($product['stock']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button--small button--secondary"
                                       href="edit.php?id=<?= e($product['id']) ?>">Edit</a>
                                    <a class="button button--small button--danger"
                                       href="delete.php?id=<?= e($product['id']) ?>">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
