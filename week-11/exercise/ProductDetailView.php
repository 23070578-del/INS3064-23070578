<?php

require_once __DIR__ . '/BaseView.php';

class ProductDetailView extends BaseView
{
    public function render(array $data): string
    {
        $product = $data['product'] ?? null;

        if (!$product) {
            $content = '<h1>Product not found</h1>';
        } else {
            $name = $this->escape((string) $product['name']);
            $price = $this->escape((string) $product['price']);
            $stock = $this->escape((string) $product['stock']);

            $content = '
                <h1>Product Details</h1>
                <div class="product-card">
                    <h2>' . $name . '</h2>
                    <p>Price: $' . $price . '</p>
                    <p>Stock: ' . $stock . '</p>
                </div>';
        }

        $content .= '<a class="button" href="index.php">Back to List</a>';

        return $this->renderLayout('Product Details', $content);
    }
}
