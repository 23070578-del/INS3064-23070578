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
    set_flash('error', 'Choose a valid product to edit.');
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

$categoryStatement = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$categoryStatement->execute();
$categories = $categoryStatement->fetchAll();
$values = [
    'name' => (string) $product['name'],
    'category_id' => (string) $product['category_id'],
    'price' => (string) $product['price'],
    'stock' => (string) $product['stock'],
    'description' => (string) ($product['description'] ?? ''),
];
$existingImage = safe_product_image_name($product['image']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $values = submitted_product_values();
    [$updatedProduct, $errors] = validate_product_values($pdo, $values);

    if ($errors !== []) {
        set_flash('error', implode(' ', $errors));
    } else {
        $newImageName = null;
        $saved = false;
        try {
            $newImageName = store_product_image($_FILES['image'] ?? null);
            $updatedProduct['image'] = $newImageName ?? $product['image'];
            $updatedProduct['id'] = $id;
            $updateStatement = $pdo->prepare(
                'UPDATE products
                 SET name = :name, category_id = :category_id, price = :price,
                     stock = :stock, description = :description, image = :image
                 WHERE id = :id'
            );
            $updateStatement->execute($updatedProduct);
            $saved = true;
        } catch (PDOException $exception) {
            delete_product_image($newImageName);
            error_log('Exercise 12 product update failed: ' . $exception->getMessage());
            set_flash('error', 'The product could not be updated. Please try again.');
        } catch (RuntimeException $exception) {
            delete_product_image($newImageName);
            set_flash('error', $exception->getMessage());
        }

        if ($saved) {
            if ($newImageName !== null && $existingImage !== null && $newImageName !== $existingImage
                && !delete_product_image($existingImage)) {
                set_flash('error', 'Product updated, but the previous image could not be removed.');
                redirect_to('index.php');
            }

            set_flash('success', 'Product updated successfully.');
            redirect_to('index.php');
        }
    }
}

$pageTitle = 'Edit Product';
$activePage = 'products';
require __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Inventory workspace / Products</p>
        <h1>Edit Product</h1>
        <p class="page-description">Update the details for “<?= e($product['name']) ?>”.</p>
    </div>
    <a class="button button--secondary" href="index.php">Back to Products</a>
</section>

<section class="panel form-panel" aria-labelledby="product-form-heading">
    <div class="panel-heading">
        <div>
            <h2 id="product-form-heading">Product information</h2>
            <p>Product name, category, price, and stock are required.</p>
        </div>
    </div>
    <form class="product-form" method="post" enctype="multipart/form-data"
          action="edit.php?id=<?= e($id) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <div class="form-field">
            <label for="name">Name <span class="required-mark">*</span></label>
            <input id="name" name="name" type="text" maxlength="150" required
                   value="<?= e($values['name']) ?>">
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
                <?php if (!in_array($values['category_id'], array_map('strval', array_column($categories, 'id')), true)): ?>
                    <option value="<?= e($values['category_id']) ?>" selected>Invalid category selection</option>
                <?php endif; ?>
            </select>
        </div>
        <div class="form-row">
            <div class="form-field">
                <label for="price">Price <span class="required-mark">*</span></label>
                <input id="price" name="price" type="number" min="0.01" max="99999999.99"
                       step="0.01" required value="<?= e($values['price']) ?>">
            </div>
            <div class="form-field">
                <label for="stock">Stock <span class="required-mark">*</span></label>
                <input id="stock" name="stock" type="number" min="0" step="1"
                       required value="<?= e($values['stock']) ?>">
            </div>
        </div>
        <div class="form-field">
            <label for="description">Description <span class="optional-label">Optional</span></label>
            <textarea id="description" name="description" rows="5"><?= e($values['description']) ?></textarea>
        </div>
        <div class="form-field">
            <label for="image">Replace image <span class="optional-label">Optional</span></label>
            <?php if ($existingImage !== null): ?>
                <div class="image-preview">
                    <img src="uploads/<?= e($existingImage) ?>" alt="<?= e($product['name']) ?>">
                    <span>Current image</span>
                </div>
            <?php endif; ?>
            <input id="image" name="image" type="file"
                   accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
            <small>JPEG, PNG, GIF, or WEBP; maximum size 2 MB. Leave blank to keep the current image.</small>
        </div>
        <div class="form-actions">
            <button class="button button--primary" type="submit">Save Changes</button>
            <a class="button button--ghost" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/footer.php'; ?>
