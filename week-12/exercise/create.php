<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$categoryStatement = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$categoryStatement->execute();
$categories = $categoryStatement->fetchAll();
$values = empty_product_values();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $values = submitted_product_values();
    [$product, $errors] = validate_product_values($pdo, $values);

    if ($errors !== []) {
        set_flash('error', implode(' ', $errors));
    } else {
        $imageName = null;
        try {
            $imageName = store_product_image($_FILES['image'] ?? null);
            $product['image'] = $imageName;
            $insertStatement = $pdo->prepare(
                'INSERT INTO products (name, category_id, price, stock, description, image)
                 VALUES (:name, :category_id, :price, :stock, :description, :image)'
            );
            $insertStatement->execute($product);
        } catch (PDOException $exception) {
            delete_product_image($imageName);
            error_log('Exercise 12 product creation failed: ' . $exception->getMessage());
            set_flash('error', 'The product could not be saved. Please try again.');
        } catch (RuntimeException $exception) {
            delete_product_image($imageName);
            set_flash('error', $exception->getMessage());
        }

        if (!isset($_SESSION['flash']) || ($_SESSION['flash']['type'] ?? '') !== 'error') {
            set_flash('success', 'Product created successfully.');
            redirect_to('index.php');
        }
    }
}

$pageTitle = 'Add Product';
$activePage = 'products';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Inventory workspace / Products</p>
        <h1>Add New Product</h1>
        <p class="page-description">Enter product details and set its category, price, and stock.</p>
    </div>
    <a class="button button--secondary" href="index.php">Back to Products</a>
</section>

<section class="panel form-panel" aria-labelledby="product-form-heading">
    <div class="panel-heading">
        <div>
            <h2 id="product-form-heading">Product information</h2>
            <p>All fields are required except the description and image.</p>
        </div>
    </div>
    <form class="product-form" method="post" enctype="multipart/form-data" action="create.php">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <div class="form-field">
            <label for="name">Name <span class="required-mark">*</span></label>
            <input id="name" name="name" type="text" maxlength="150" required
                   value="<?= e($values['name']) ?>" placeholder="e.g. Wireless Mouse">
        </div>
        <div class="form-field">
            <label for="category_id">Category <span class="required-mark">*</span></label>
            <select id="category_id" name="category_id" required>
                <option value="">Select a category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['id']) ?>"
                        <?= $values['category_id'] === (string) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
                <?php if ($values['category_id'] !== ''
                    && !in_array($values['category_id'], array_map('strval', array_column($categories, 'id')), true)): ?>
                    <option value="<?= e($values['category_id']) ?>" selected>Invalid category selection</option>
                <?php endif; ?>
            </select>
        </div>
        <div class="form-row">
            <div class="form-field">
                <label for="price">Price <span class="required-mark">*</span></label>
                <input id="price" name="price" type="number" min="0.01" max="99999999.99"
                       step="0.01" required value="<?= e($values['price']) ?>" placeholder="0.00">
            </div>
            <div class="form-field">
                <label for="stock">Stock <span class="required-mark">*</span></label>
                <input id="stock" name="stock" type="number" min="0" step="1"
                       required value="<?= e($values['stock']) ?>" placeholder="0">
            </div>
        </div>
        <div class="form-field">
            <label for="description">Description <span class="optional-label">Optional</span></label>
            <textarea id="description" name="description" rows="5"
                      placeholder="Describe the product"><?= e($values['description']) ?></textarea>
        </div>
        <div class="form-field">
            <label for="image">Product image <span class="optional-label">Optional</span></label>
            <input id="image" name="image" type="file"
                   accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
            <small>JPEG, PNG, GIF, or WEBP; maximum size 2 MB.</small>
        </div>
        <div class="form-actions">
            <button class="button button--primary" type="submit">Create Product</button>
            <a class="button button--ghost" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
