<section class="page-heading">
    <div>
        <p class="eyebrow">Catalog management / Products</p>
        <h1><?= $escape($product['name']) ?></h1>
        <p class="page-description">Product details and catalog information.</p>
    </div>
    <div class="heading-actions">
        <a class="button button--secondary" href="index.php?route=products&amp;action=edit&amp;id=<?= $escape($product['id']) ?>">Edit Product</a>
        <a class="button button--ghost" href="index.php?route=products">Back to Products</a>
    </div>
</section>

<section class="panel detail-panel" aria-label="Product details">
    <?php if ($product['image_url'] !== null): ?>
        <div class="detail-image-wrap">
            <img class="detail-image" src="uploads/<?= $escape($product['image_url']) ?>"
                 alt="<?= $escape($product['name']) ?>">
        </div>
    <?php else: ?>
        <div class="detail-image-wrap detail-image-wrap--empty">No product image</div>
    <?php endif; ?>
    <div class="detail-content">
        <span class="eyebrow">Product #<?= $escape($product['id']) ?></span>
        <h2><?= $escape($product['name']) ?></h2>
        <p class="detail-price"><?= $escape(number_format((float) $product['price'], 2)) ?></p>
        <dl class="detail-list">
            <div>
                <dt>Category</dt>
                <dd><?= $product['category_name'] === null ? 'Uncategorized' : $escape($product['category_name']) ?></dd>
            </div>
            <div>
                <dt>Description</dt>
                <dd><?= $product['description'] === null || $product['description'] === ''
                    ? '<span class="muted">No description provided.</span>'
                    : nl2br($escape($product['description'])) ?></dd>
            </div>
            <div>
                <dt>Created</dt>
                <dd><?= $escape($product['created_at']) ?></dd>
            </div>
            <div>
                <dt>Last updated</dt>
                <dd><?= $escape($product['updated_at']) ?></dd>
            </div>
        </dl>
        <form class="detail-delete-form" method="post"
              action="index.php?route=products&amp;action=delete&amp;id=<?= $escape($product['id']) ?>">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
            <button class="button button--danger" type="submit">Delete Product</button>
        </form>
    </div>
</section>
