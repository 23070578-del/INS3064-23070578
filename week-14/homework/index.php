<section class="page-heading">
    <div>
        <p class="eyebrow">INS3064 · Homework 15</p>
        <h1>Dashboard</h1>
        <p class="page-description">A quick overview of your product management catalog.</p>
    </div>
</section>

<section class="dashboard-cards" aria-label="Catalog summary">
    <article class="panel summary-card">
        <span class="summary-label">Categories</span>
        <strong><?= $escape($summary['category_count']) ?></strong>
        <a href="index.php?route=categories">Manage categories</a>
    </article>
    <article class="panel summary-card">
        <span class="summary-label">Products</span>
        <strong><?= $escape($summary['product_count']) ?></strong>
        <a href="index.php?route=products">Manage products</a>
    </article>
</section>

<section class="panel dashboard-welcome">
    <h2>Welcome to Product Management</h2>
    <p>Use the navigation to manage categories and maintain the product catalog.</p>
    <a class="button button--primary" href="index.php?route=products&amp;action=create">Add a product</a>
</section>
