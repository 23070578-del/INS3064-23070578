<section class="page-heading">
    <div>
        <p class="eyebrow">Catalog management / Products</p>
        <h1>Edit product</h1>
        <p class="page-description">Update the details for “<?= $escape($product['name']) ?>”.</p>
    </div>
    <a class="button button--secondary" href="index.php?route=products">Back to Products</a>
</section>

<section class="panel form-panel" aria-labelledby="product-form-heading">
    <div class="panel-heading">
        <div>
            <h2 id="product-form-heading">Product details</h2>
            <p>Product name and price are required. Category and image are optional.</p>
        </div>
    </div>
    <form class="category-form" method="post" enctype="multipart/form-data"
          action="index.php?route=products&amp;action=edit&amp;id=<?= $escape($product['id']) ?>">
        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
        <div class="form-field">
            <label for="name">Product name <span class="required-mark">*</span></label>
            <input id="name" name="name" type="text" maxlength="150" required
                   value="<?= $escape($values['name']) ?>">
            <small>Use a concise, recognizable product name.</small>
        </div>
        <div class="form-field">
            <label for="description">Description <span class="optional-label">Optional</span></label>
            <textarea id="description" name="description" rows="5"><?= $escape($values['description']) ?></textarea>
        </div>
        <div class="form-field">
            <label for="price">Price <span class="required-mark">*</span></label>
            <input id="price" name="price" type="number" min="0" max="99999999.99"
                   step="0.01" required value="<?= $escape($values['price']) ?>">
            <small>Enter a non-negative amount with up to two decimal places.</small>
        </div>
        <div class="form-field">
            <label for="category_id">Category <span class="optional-label">Optional</span></label>
            <select id="category_id" name="category_id">
                <option value="" <?= $values['category_id'] === '' ? 'selected' : '' ?>>No category</option>
                <?php
                $hasSelectedCategory = false;
                foreach ($categories as $category):
                    if ((string) $category['id'] === $values['category_id']) {
                        $hasSelectedCategory = true;
                    }
                ?>
                    <option value="<?= $escape($category['id']) ?>"
                        <?= (string) $category['id'] === $values['category_id'] ? 'selected' : '' ?>>
                        <?= $escape($category['name']) ?>
                    </option>
                <?php endforeach; ?>
                <?php if ($values['category_id'] !== '' && !$hasSelectedCategory): ?>
                    <option value="<?= $escape($values['category_id']) ?>" selected>Invalid category selection</option>
                <?php endif; ?>
            </select>
            <?php if ($categories === []): ?>
                <small>No categories exist yet. You can save the product without a category.</small>
            <?php endif; ?>
        </div>
        <div class="form-field">
            <label for="image">Replace product image <span class="optional-label">Optional</span></label>
            <?php if ($product['image_url'] !== null): ?>
                <div class="image-preview">
                    <img src="uploads/<?= $escape($product['image_url']) ?>" alt="<?= $escape($product['name']) ?>">
                    <span>Current image</span>
                </div>
            <?php endif; ?>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
            <small>Choose a new JPEG, PNG, or GIF (maximum 2 MB). Leave empty to keep the current image.</small>
        </div>
        <div class="form-actions">
            <button class="button button--primary" type="submit">Save Changes</button>
            <a class="button button--ghost" href="index.php?route=products">Cancel</a>
        </div>
    </form>
</section>
