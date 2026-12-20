<?php

require_once __DIR__ . '/BaseView.php';

class ProductListView extends BaseView
{
    public function render(array $data): string
    {
        $products = $data['products'] ?? [];

        $content = '<h1>Product List</h1>';

        foreach ($products as $product) {
            $id = (int) $product['id'];
            $name = $this->escape((string) $product['name']);
            $price = $this->escape((string) $product['price']);

            $content .= '
                <div class="product-card">
                    <h2>' . $name . '</h2>
                    <p>Price: $' . $price . '</p>
                    <a class="button"
                       href="index.php?action=detail&id=' . $id . '">
                       View Details
                    </a>
                </div>';
        }

        return $this->renderLayout('Product List', $content);
    }
}
