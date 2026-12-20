<h1>Product Details</h1>

<?php if ($product): ?>

    <div class="product-card">
        <h2><?= htmlspecialchars($product['name']) ?></h2>

        <p>Price:
            $<?= htmlspecialchars((string)$product['price']) ?>
        </p>

        <p>Stock:
            <?= htmlspecialchars((string)$product['stock']) ?>
        </p>
    </div>

<?php else: ?>

    <p>Product not found.</p>

<?php endif; ?>

<a class="button" href="index.php">Back to List</a>
