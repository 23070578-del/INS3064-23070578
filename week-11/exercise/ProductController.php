<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../views/ProductListView.php';
require_once __DIR__ . '/../views/ProductDetailView.php';
require_once __DIR__ . '/../views/ErrorView.php';

class ProductController
{
    private Product $productModel;

    public function __construct(PDO $pdo)
    {
        $this->productModel = new Product($pdo);
    }

    public function list(): void
    {
        $products = $this->productModel->getAll();

        $view = new ProductListView();

        echo $view->render([
            'products' => $products
        ]);
    }

    public function detail(int $id): void
    {
        $product = $this->productModel->getById($id);

        $view = new ProductDetailView();

        echo $view->render([
            'product' => $product
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);

        $view = new ErrorView();

        echo $view->render([
            'code' => 404,
            'message' => 'Page not found.'
        ]);
    }
}
