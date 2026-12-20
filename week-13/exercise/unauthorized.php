<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
http_response_code(403);
$pageTitle = '403 Forbidden';
$activePage = '';
require __DIR__ . '/includes/header.php';
?>
<section class="card message-card forbidden-card">
    <p class="status-code">403</p>
    <h1>Forbidden</h1>
    <p>You do not have permission to access this page. Contact an administrator if you believe this is a mistake.</p>
    <a class="button button--primary" href="dashboard.php">Back to Dashboard</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
