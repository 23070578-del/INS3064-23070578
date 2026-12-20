<?php

declare(strict_types=1);

class Csrf
{
    public function ensureToken(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])
            || !preg_match('/\A[a-f0-9]{64}\z/', $_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public function getToken(): string
    {
        return $this->ensureToken();
    }

    public function hiddenInput(string $classAttribute = ''): string
    {
        $attributes = $classAttribute !== '' ? ' ' . $classAttribute : '';
        return '<input type="hidden" name="csrf_token"' . $attributes
            . ' value="' . htmlspecialchars($this->getToken(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public function validateRequest(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return true;
        }

        $submitted = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
            ? $_POST['csrf_token']
            : '';
        $stored = $this->ensureToken();

        return hash_equals($stored, $submitted);
    }

    public function rejectInvalidRequest(): void
    {
        http_response_code(403);
        header('Cache-Control: no-store');
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
            . '<title>Forbidden</title></head><body><h1>403 Forbidden</h1>'
            . '<p>The form session is invalid or has expired. Please reload the page and try again.</p>'
            . '</body></html>';
        exit;
    }
}
