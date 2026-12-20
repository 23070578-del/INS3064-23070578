<?php

require_once __DIR__ . '/BaseView.php';

class ErrorView extends BaseView
{
    public function render(array $data): string
    {
        $code = (int) ($data['code'] ?? 500);

        $message = $this->escape(
            (string) ($data['message'] ?? 'An error occurred.')
        );

        $content = '
            <h1>Error ' . $code . '</h1>
            <p>' . $message . '</p>
            <a class="button" href="index.php">Back to Home</a>';

        return $this->renderLayout('Error ' . $code, $content);
    }
}
