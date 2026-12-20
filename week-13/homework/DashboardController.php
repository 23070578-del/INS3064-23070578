<?php

declare(strict_types=1);

class DashboardController
{
    private DashboardModel $dashboard;

    public function __construct(DashboardModel $dashboard)
    {
        $this->dashboard = $dashboard;
    }

    public function index(): void
    {
        $summary = $this->dashboard->getSummary();
        $escape = static function ($value): string {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $csrfToken = $_SESSION['csrf_token'] ?? '';

        ob_start();
        require __DIR__ . '/../views/dashboard/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }
}
