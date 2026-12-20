<section class="page-heading">
    <div>
        <p class="eyebrow">Catalog management</p>
        <h1>Products</h1>
        <p class="page-description">Manage product details, categories, and images.</p>
    </div>
    <button class="button button--primary" id="open-product-modal" type="button">
        <span aria-hidden="true">+</span>
        Add Product
    </button>
</section>

<section class="panel filter-panel" aria-label="Product search and filters">
    <form class="filter-form" method="get" action="index.php">
        <input type="hidden" name="route" value="products">
        <div class="filter-search">
            <label for="search">Search products</label>
            <input id="search" name="search" type="search" maxlength="150"
                   value="<?= $escape($filters['search']) ?>" placeholder="Search by product name">
        </div>
        <div class="filter-category">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $escape($category['id']) ?>"
                        <?= (string) $category['id'] === $filters['category_id'] ? 'selected' : '' ?>>
                        <?= $escape($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-actions">
            <button class="button button--primary" type="submit">Apply filters</button>
            <a class="button button--ghost" href="index.php?route=products">Reset</a>
        </div>
    </form>
</section>

<section class="panel product-panel" aria-labelledby="product-list-heading">
    <div id="ajax-notifications" class="ajax-notifications" aria-live="polite"></div>
    <div id="loading-spinner" class="loading-spinner" role="status" aria-label="Loading products" hidden>
        <span class="spinner" aria-hidden="true"></span>
        <span>Loading products...</span>
    </div>
    <div class="panel-heading">
        <div>
            <h2 id="product-list-heading">Product catalog</h2>
            <p><?= $escape($totalProducts) ?> product<?= $totalProducts === 1 ? '' : 's' ?> found</p>
        </div>
        <span class="count-badge">Page <?= $escape($currentPage) ?> of <?= $escape($totalPages) ?></span>
    </div>

    <div id="ajax-empty-state" class="empty-state" hidden>
        <span class="empty-state-icon" aria-hidden="true">P</span>
        <h3>No products found</h3>
        <p>Try adjusting your search or filters.</p>
    </div>

    <noscript>
        <?php if ($products === []): ?>
            <div class="empty-state">
                <h3>No products found</h3>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="product-table">
                <thead>
                    <tr>
                        <th scope="col">Image</th>
                        <th scope="col">Product</th>
                        <th scope="col">Price</th>
                        <th scope="col">Category</th>
                        <th scope="col">Created Date</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <?php if ($product['image_url'] !== null): ?>
                                    <img class="product-thumbnail"
                                         src="uploads/<?= $escape($product['image_url']) ?>"
                                         alt="<?= $escape($product['name']) ?>">
                                <?php else: ?>
                                    <span class="product-thumbnail product-thumbnail--empty" aria-label="No image">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a class="product-title" href="index.php?route=products&amp;action=view&amp;id=<?= $escape($product['id']) ?>">
                                    <?= $escape($product['name']) ?>
                                </a>
                                <span class="product-subtitle">#<?= $escape($product['id']) ?></span>
                            </td>
                            <td class="price-cell"><?= $escape(number_format((float) $product['price'], 2)) ?></td>
                            <td>
                                <?php if ($product['category_name'] !== null): ?>
                                    <span class="category-pill"><?= $escape($product['category_name']) ?></span>
                                <?php else: ?>
                                    <span class="muted">Uncategorized</span>
                                <?php endif; ?>
                            </td>
                            <td class="date-cell"><?= $escape($product['created_at']) ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button--small button--secondary"
                                       href="index.php?route=products&amp;action=edit&amp;id=<?= $escape($product['id']) ?>">Edit</a>
                                    <form method="post" action="index.php?route=products&amp;action=delete&amp;id=<?= $escape($product['id']) ?>">
                                        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                                        <button class="button button--small button--danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Product pages">
                <div class="pagination-summary">Page <?= $escape($currentPage) ?> of <?= $escape($totalPages) ?></div>
                <div class="pagination-links">
                    <?php if ($previousUrl !== null): ?>
                        <a class="pagination-link" href="<?= $escape($previousUrl) ?>" rel="prev">Previous</a>
                    <?php else: ?>
                        <span class="pagination-link pagination-link--disabled">Previous</span>
                    <?php endif; ?>

                    <?php foreach ($pagination as $pageLink): ?>
                        <?php if ($pageLink['number'] === $currentPage): ?>
                            <span class="pagination-link pagination-link--current" aria-current="page">
                                <?= $escape($pageLink['number']) ?>
                            </span>
                        <?php else: ?>
                            <a class="pagination-link" href="<?= $escape($pageLink['url']) ?>">
                                <?= $escape($pageLink['number']) ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if ($nextUrl !== null): ?>
                        <a class="pagination-link" href="<?= $escape($nextUrl) ?>" rel="next">Next</a>
                    <?php else: ?>
                        <span class="pagination-link pagination-link--disabled">Next</span>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
        <?php endif; ?>
    </noscript>

    <div class="table-wrap" id="ajax-product-table">
        <table class="product-table">
            <thead>
                <tr>
                    <th scope="col">Image</th>
                    <th scope="col">Product</th>
                    <th scope="col">Price</th>
                    <th scope="col">Category</th>
                    <th scope="col">Created Date</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="product-table-body"></tbody>
        </table>
    </div>
</section>

<div id="product-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="product-modal-title" hidden>
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-dialog">
        <div class="modal-heading">
            <h2 id="product-modal-title">Add product</h2>
            <button type="button" class="modal-close" data-close-modal aria-label="Close">&times;</button>
        </div>
        <div id="product-form-errors" class="form-errors" role="alert"></div>
        <form id="ajax-product-form" method="post" enctype="multipart/form-data"
              action="index.php?route=products&amp;action=create">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
            <div class="form-field">
                <label for="ajax-name">Product name *</label>
                <input id="ajax-name" name="name" type="text" maxlength="150" required>
            </div>
            <div class="form-field">
                <label for="ajax-description">Description</label>
                <textarea id="ajax-description" name="description" rows="4"></textarea>
            </div>
            <div class="form-field">
                <label for="ajax-price">Price *</label>
                <input id="ajax-price" name="price" type="number" min="0" max="99999999.99" step="0.01" required>
            </div>
            <div class="form-field">
                <label for="ajax-category-id">Category</label>
                <select id="ajax-category-id" name="category_id">
                    <option value="">No category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $escape($category['id']) ?>"><?= $escape($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="ajax-image">Product image</label>
                <input id="ajax-image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
            </div>
            <div class="form-actions">
                <button class="button button--primary" type="submit">Add Product</button>
                <button class="button button--ghost" type="button" data-close-modal>Cancel</button>
            </div>
        </form>
    </div>
</div>
