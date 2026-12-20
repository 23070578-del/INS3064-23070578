<?php
echo '<h1>Product List</h1>';

foreach ($products as $product):
?>
    <div class="product-card">
        <h2><?= htmlspecialchars($product['name']) ?></h2>

        <p>Price:
            $<?= htmlspecialchars((string)$product['price']) ?>
        </p>

        <a class="button"
           href="index.php?action=detail&id=<?= (int)$product['id'] ?>">
            View Details
        </a>
    </div>
<?php endforeach; ?>
