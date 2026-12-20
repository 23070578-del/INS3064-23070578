<?php

declare(strict_types=1);

class ApiController
{
    private const MAX_IMAGE_SIZE = 2097152;

    private ProductModel $products;
    private CategoryModel $categories;
    private Auth $auth;
    private string $uploadDirectory;

    public function __construct(ProductModel $products, CategoryModel $categories, Auth $auth)
    {
        $this->products = $products;
        $this->categories = $categories;
        $this->auth = $auth;
        $this->uploadDirectory = dirname(__DIR__, 2) . '/public/uploads';
    }

    public function dispatch(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');

        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $resource = isset($_GET['resource']) && is_string($_GET['resource'])
            ? strtolower(trim($_GET['resource'])) : '';
        $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : null;

        if (!$this->auth->check()) {
            $this->respond(false, null, 'Authentication required.', ['auth' => 'Please log in.'], 401);
        }

        if ($resource === 'products' && $method === 'GET') {
            $this->getProducts();
            return;
        }
        if ($resource === 'products' && $method === 'POST') {
            $this->createProduct();
            return;
        }
        if ($resource === 'products' && $method === 'DELETE') {
            $this->deleteProduct($id);
            return;
        }
        if ($resource === 'categories' && $method === 'GET') {
            $this->getCategories();
            return;
        }

        $this->respond(false, null, 'API endpoint not found.', ['endpoint' => 'The requested endpoint does not exist.'], 404);
    }

    private function getProducts(): void
    {
        $search = isset($_GET['search']) && is_string($_GET['search'])
            ? trim($_GET['search']) : '';
        $categoryId = null;
        if (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
            $categoryId = filter_var($_GET['category_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($categoryId === false) {
                $this->respond(false, null, 'Invalid category filter.', ['category_id' => 'Choose a valid category.'], 422);
            }
        }

        $products = $this->products->findAll(
            $search === '' ? null : $search,
            $categoryId,
            1000,
            0
        );
        foreach ($products as &$product) {
            $product['image_url'] = $this->safeImageName($product['image'] ?? null);
            unset($product['image']);
        }
        unset($product);

        $this->respond(true, $products, 'Products retrieved successfully.', [], 200);
    }

    private function getCategories(): void
    {
        $this->respond(true, $this->categories->findAll(), 'Categories retrieved successfully.', [], 200);
    }

    private function createProduct(): void
    {
        if (!$this->validateCsrf()) {
            $this->respond(false, null, 'Invalid or expired form session.', ['csrf_token' => 'A valid CSRF token is required.'], 403);
        }

        $values = [
            'name' => isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '',
            'description' => isset($_POST['description']) && is_string($_POST['description']) ? trim($_POST['description']) : '',
            'price' => isset($_POST['price']) && is_string($_POST['price']) ? trim($_POST['price']) : '',
            'category_id' => isset($_POST['category_id']) && is_string($_POST['category_id']) ? trim($_POST['category_id']) : '',
        ];
        $errors = [];

        if ($values['name'] === '') {
            $errors['name'] = 'Product name is required.';
        } elseif (strlen($values['name']) > 150) {
            $errors['name'] = 'Product name must be 150 characters or fewer.';
        }
        if (!preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $values['price'])) {
            $errors['price'] = 'Enter a valid price with up to two decimal places.';
        }

        $categoryId = null;
        if ($values['category_id'] !== '') {
            $categoryId = filter_var($values['category_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($categoryId === false || $this->categories->findById($categoryId) === null) {
                $errors['category_id'] = 'Choose a valid category.';
                $categoryId = null;
            }
        }

        if ($errors !== []) {
            $this->respond(false, null, 'Validation failed.', $errors, 422);
        }

        [$imageName, $imageError] = $this->receiveImage();
        if ($imageError !== null) {
            $this->respond(false, null, 'Validation failed.', ['image' => $imageError], 422);
        }

        $product = [
            'name' => $values['name'],
            'description' => $values['description'] === '' ? null : $values['description'],
            'price' => $values['price'],
            'category_id' => $categoryId,
            'image' => $imageName,
        ];

        try {
            $id = $this->products->create($product);
            $created = $this->products->findById($id);
            if ($created !== null) {
                $created['image_url'] = $this->safeImageName($created['image'] ?? null);
                unset($created['image']);
            }
            $this->respond(true, $created, 'Product created successfully.', [], 201);
        } catch (Throwable $exception) {
            error_log('API product creation failed: ' . $exception->getMessage());
            if ($imageName !== null) {
                @unlink($this->uploadDirectory . DIRECTORY_SEPARATOR . $imageName);
            }
            $this->respond(false, null, 'The product could not be created.', ['product' => 'Please try again.'], 500);
        }
    }

    private function deleteProduct($id): void
    {
        if (!$this->validateCsrf()) {
            $this->respond(false, null, 'Invalid or expired form session.', ['csrf_token' => 'A valid CSRF token is required.'], 403);
        }
        if ($id === false || $id === null) {
            $this->respond(false, null, 'Invalid product ID.', ['id' => 'The product ID must be a positive integer.'], 422);
        }

        $product = $this->products->findById($id);
        if ($product === null) {
            $this->respond(false, null, 'Product not found.', ['id' => 'The product does not exist.'], 404);
        }

        try {
            if (!$this->products->delete($id)) {
                $this->respond(false, null, 'Product not found.', ['id' => 'The product does not exist.'], 404);
            }
        } catch (Throwable $exception) {
            error_log('API product deletion failed: ' . $exception->getMessage());
            $this->respond(false, null, 'The product could not be deleted.', ['product' => 'Please try again.'], 500);
        }

        $imageName = $this->safeImageName($product['image'] ?? null);
        if ($imageName !== null) {
            @unlink($this->uploadDirectory . DIRECTORY_SEPARATOR . $imageName);
        }
        $this->respond(true, ['id' => $id], 'Product deleted successfully.', [], 200);
    }

    private function validateCsrf(): bool
    {
        $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
            ? $_POST['csrf_token'] : '';
        if ($token === '' && $this->getRequestBodyToken() !== '') {
            $token = $this->getRequestBodyToken();
        }
        $stored = is_string($_SESSION['csrf_token'] ?? null) ? $_SESSION['csrf_token'] : '';
        return $stored !== '' && hash_equals($stored, $token);
    }

    private function getRequestBodyToken(): string
    {
        $body = file_get_contents('php://input');
        if (!is_string($body) || $body === '') {
            return '';
        }
        $json = json_decode($body, true);
        return is_array($json) && isset($json['csrf_token']) && is_string($json['csrf_token'])
            ? $json['csrf_token'] : '';
    }

    private function receiveImage(): array
    {
        if (!isset($_FILES['image']) || !is_array($_FILES['image'])) {
            return [null, null];
        }

        $file = $_FILES['image'];
        $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if (!is_int($uploadError)) {
            return [null, 'The upload request is invalid.'];
        }
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if ($uploadError !== UPLOAD_ERR_OK) {
            return [null, 'The image could not be uploaded.'];
        }

        $temporaryPath = $file['tmp_name'] ?? '';
        $originalName = $file['name'] ?? '';
        if (!is_string($temporaryPath) || !is_string($originalName) || !is_uploaded_file($temporaryPath)) {
            return [null, 'The image upload could not be verified.'];
        }

        $actualSize = @filesize($temporaryPath);
        if ($actualSize === false) {
            return [null, 'The image size could not be verified.'];
        }
        if ($actualSize < 1) {
            return [null, 'Choose a non-empty image.'];
        }
        if ($actualSize > self::MAX_IMAGE_SIZE) {
            return [null, 'Images must be 2 MB or smaller.'];
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = [
            'jpg' => ['mime' => 'image/jpeg', 'stored' => 'jpg'],
            'jpeg' => ['mime' => 'image/jpeg', 'stored' => 'jpg'],
            'png' => ['mime' => 'image/png', 'stored' => 'png'],
            'gif' => ['mime' => 'image/gif', 'stored' => 'gif'],
        ];
        if (!isset($allowed[$extension]) || !function_exists('finfo_open')) {
            return [null, 'Choose a JPEG, PNG, or GIF image.'];
        }

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo === false ? false : finfo_file($fileInfo, $temporaryPath);
        if ($fileInfo !== false) {
            finfo_close($fileInfo);
        }
        if ($mimeType !== $allowed[$extension]['mime']) {
            return [null, 'The image content does not match its file extension.'];
        }

        $dimensions = @getimagesize($temporaryPath);
        if ($dimensions === false || ($dimensions['mime'] ?? '') !== $allowed[$extension]['mime']) {
            return [null, 'The uploaded file is not a valid image.'];
        }
        if (!is_dir($this->uploadDirectory) || !is_writable($this->uploadDirectory)) {
            return [null, 'Images cannot be saved right now.'];
        }

        $imageName = bin2hex(random_bytes(16)) . '.' . $allowed[$extension]['stored'];
        if (!@move_uploaded_file($temporaryPath, $this->uploadDirectory . DIRECTORY_SEPARATOR . $imageName)) {
            return [null, 'The image could not be saved.'];
        }
        return [$imageName, null];
    }

    private function safeImageName($imageName): ?string
    {
        if (!is_string($imageName)
            || !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|gif)\z/', $imageName)) {
            return null;
        }
        return $imageName;
    }

    private function respond(bool $success, $data, string $message, array $errors, int $status): void
    {
        http_response_code($status);
        echo json_encode([
            'success' => $success,
            'data' => $data,
            'message' => $message,
            'errors' => $errors,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
