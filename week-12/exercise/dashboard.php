<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$summaryStatement = $pdo->prepare(
    'SELECT COUNT(*) AS total_products,
            COALESCE(SUM(price * stock), 0) AS inventory_value,
            COALESCE(AVG(price), 0) AS average_price
     FROM products'
);
$summaryStatement->execute();
$summary = $summaryStatement->fetch();

$lowStockCountStatement = $pdo->prepare(
    'SELECT COUNT(*) FROM products WHERE stock < :stock_limit'
);
$lowStockCountStatement->bindValue(':stock_limit', 10, PDO::PARAM_INT);
$lowStockCountStatement->execute();
$summary['low_stock_count'] = (int) $lowStockCountStatement->fetchColumn();

$categoryStatement = $pdo->prepare(
    'SELECT c.id, c.name, COUNT(p.id) AS product_count
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY c.name'
);
$categoryStatement->execute();
$categoryStats = $categoryStatement->fetchAll();

$lowStockStatement = $pdo->prepare(
    'SELECT p.id, p.name, p.stock, p.price, c.name AS category_name
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.stock < :stock_limit
     ORDER BY p.stock ASC, p.name ASC'
);
$lowStockStatement->bindValue(':stock_limit', 10, PDO::PARAM_INT);
$lowStockStatement->execute();
$lowStockProducts = $lowStockStatement->fetchAll();

$expensiveStatement = $pdo->prepare(
    'SELECT p.id, p.name, p.price, p.stock, c.name AS category_name
     FROM products p
     JOIN categories c ON c.id = p.category_id
     ORDER BY p.price DESC, p.id ASC
     LIMIT 1'
);
$expensiveStatement->execute();
$mostExpensiveProduct = $expensiveStatement->fetch();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Exercise 12 / Overview</p>
        <h1>Dashboard</h1>
        <p class="page-description">A snapshot of your product catalog and current inventory.</p>
    </div>
    <a class="button button--primary" href="index.php">View Products</a>
</section>

<section class="summary-grid" aria-label="Inventory summary">
    <article class="panel summary-card">
        <span class="summary-label">Total Products</span>
        <strong><?= number_format((int) $summary['total_products']) ?></strong>
        <span class="summary-note">Products in the catalog</span>
    </article>
    <article class="panel summary-card">
        <span class="summary-label">Total Inventory Value</span>
        <strong><?= number_format((float) $summary['inventory_value'], 2) ?></strong>
        <span class="summary-note">Price multiplied by stock</span>
    </article>
    <article class="panel summary-card">
        <span class="summary-label">Average Price</span>
        <strong><?= number_format((float) $summary['average_price'], 2) ?></strong>
        <span class="summary-note">Average listed product price</span>
    </article>
    <article class="panel summary-card">
        <span class="summary-label">Low Stock Count</span>
        <strong><?= number_format((int) $summary['low_stock_count']) ?></strong>
        <span class="summary-note">Products with fewer than 10 units</span>
    </article>
</section>

<section class="dashboard-grid">
    <section class="panel" aria-labelledby="category-stats-heading">
        <div class="panel-heading">
            <div>
                <h2 id="category-stats-heading">Products per Category</h2>
                <p>Product distribution across categories.</p>
            </div>
        </div>
        <?php if ($categoryStats === []): ?>
            <p class="panel-empty">No categories are available.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="compact-table">
                    <thead>
                        <tr><th scope="col">Category</th><th scope="col">Products</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categoryStats as $category): ?>
                            <tr>
                                <td><?= e($category['name']) ?></td>
                                <td><?= number_format((int) $category['product_count']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel expensive-panel" aria-labelledby="expensive-heading">
        <div class="panel-heading">
            <div>
                <h2 id="expensive-heading">Most Expensive Product</h2>
                <p>Highest current price in the catalog.</p>
            </div>
        </div>
        <?php if ($mostExpensiveProduct === false): ?>
            <p class="panel-empty">No products are available yet.</p>
        <?php else: ?>
            <div class="expensive-product">
                <span class="expensive-icon" aria-hidden="true">$</span>
                <div>
                    <h3><?= e($mostExpensiveProduct['name']) ?></h3>
                    <p><?= e($mostExpensiveProduct['category_name']) ?> · Stock <?= e($mostExpensiveProduct['stock']) ?></p>
                    <strong><?= number_format((float) $mostExpensiveProduct['price'], 2) ?></strong>
                </div>
            </div>
        <?php endif; ?>
    </section>
</section>

<section class="panel low-stock-panel" aria-labelledby="low-stock-heading">
    <div class="panel-heading">
        <div>
            <h2 id="low-stock-heading">Low Stock Alert</h2>
            <p>Products with fewer than 10 units in stock.</p>
        </div>
        <span class="alert-count"><?= number_format(count($lowStockProducts)) ?> alert<?= count($lowStockProducts) === 1 ? '' : 's' ?></span>
    </div>
    <?php if ($lowStockProducts === []): ?>
        <p class="panel-empty">No low-stock products. Inventory levels look good.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="compact-table">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Stock Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStockProducts as $product): ?>
                        <tr>
                            <td><?= e($product['name']) ?></td>
                            <td><?= e($product['category_name']) ?></td>
                            <td><?= number_format((float) $product['price'], 2) ?></td>
                            <td><span class="stock-badge stock-badge--low"><?= e($product['stock']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
