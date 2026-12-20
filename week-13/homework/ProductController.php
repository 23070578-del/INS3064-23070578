<?php

declare(strict_types=1);

class ProductController
{
    private const ITEMS_PER_PAGE = 10;
    private const MAX_IMAGE_SIZE = 2097152;

    private ProductModel $products;
    private CategoryModel $categories;
    private string $uploadDirectory;

    public function __construct(ProductModel $products, CategoryModel $categories)
    {
        $this->products = $products;
        $this->categories = $categories;
        $this->uploadDirectory = dirname(__DIR__) . '/public/uploads';
    }

    public function dispatch(): void
    {
        $action = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'index';

        switch ($action) {
            case 'create':
                $this->create();
                return;
            case 'edit':
                $this->edit();
                return;
            case 'view':
                $this->view();
                return;
            case 'delete':
                $this->delete();
                return;
            case 'index':
                $this->index();
                return;
            default:
                http_response_code(404);
                $this->index();
        }
    }

    private function index(): void
    {
        $search = isset($_GET['search']) && is_string($_GET['search'])
            ? trim($_GET['search'])
            : '';
        $requestedCategory = isset($_GET['category_id']) && is_string($_GET['category_id'])
            ? $_GET['category_id']
            : '';
        $categoryId = null;

        if ($requestedCategory !== '') {
            $validatedCategoryId = filter_var(
                $requestedCategory,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );
            if ($validatedCategoryId !== false
                && $this->categories->findById($validatedCategoryId) !== null) {
                $categoryId = $validatedCategoryId;
            } else {
                $requestedCategory = '';
            }
        }

        $totalProducts = $this->products->count($search, $categoryId);
        $totalPages = max(1, (int) ceil($totalProducts / self::ITEMS_PER_PAGE));
        $requestedPage = filter_var(
            $_GET['page'] ?? 1,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $page = $requestedPage === false ? 1 : min($requestedPage, $totalPages);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;
        $products = $this->products->findAll(
            $search === '' ? null : $search,
            $categoryId,
            self::ITEMS_PER_PAGE,
            $offset
        );

        foreach ($products as &$product) {
            $product['image_url'] = $this->safeImageName($product['image'] ?? null);
        }
        unset($product);

        $pagination = [];
        for ($number = 1; $number <= $totalPages; $number++) {
            $parameters = ['route' => 'products', 'page' => $number];
            if ($search !== '') {
                $parameters['search'] = $search;
            }
            if ($requestedCategory !== '') {
                $parameters['category_id'] = $requestedCategory;
            }
            $pagination[] = [
                'number' => $number,
                'url' => 'index.php?' . http_build_query($parameters),
            ];
        }

        $this->render('index', [
            'products' => $products,
            'categories' => $this->categories->findAll(),
            'filters' => [
                'search' => $search,
                'category_id' => $requestedCategory,
            ],
            'pagination' => $pagination,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'previousUrl' => $page > 1 ? $this->pageUrl($page - 1, $search, $requestedCategory) : null,
            'nextUrl' => $page < $totalPages ? $this->pageUrl($page + 1, $search, $requestedCategory) : null,
        ]);
    }

    private function create(): void
    {
        $values = $this->emptyValues();
        $categories = $this->categories->findAll();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('create', ['values' => $values, 'categories' => $categories]);
            return;
        }

        $values = $this->submittedValues();
        [$product, $errors] = $this->validateValues($values);
        if ($errors !== []) {
            $this->setFlash('error', $errors[0]);
            $this->render('create', ['values' => $values, 'categories' => $categories]);
            return;
        }

        [$imageName, $uploadError] = $this->receiveImage();
        if ($uploadError !== null) {
            $this->setFlash('error', $uploadError);
            $this->render('create', ['values' => $values, 'categories' => $categories]);
            return;
        }

        $product['image'] = $imageName;
        try {
            $this->products->create($product);
        } catch (PDOException $exception) {
            if (!$this->removeStoredImage($imageName)) {
                error_log('A new image could not be removed after product creation failed.');
            }
            error_log('Product creation failed: ' . $exception->getMessage());
            $this->setFlash('error', 'Could not create the product. Please try again.');
            $this->render('create', ['values' => $values, 'categories' => $categories]);
            return;
        }

        $this->setFlash('success', 'Product created successfully.');
        $this->redirectToProducts();
    }

    private function edit(): void
    {
        $id = $this->requestedId();
        if ($id === null) {
            $this->setFlash('error', 'Invalid product ID.');
            $this->redirectToProducts();
            return;
        }

        $existingProduct = $this->products->findById($id);
        if ($existingProduct === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirectToProducts();
            return;
        }

        $categories = $this->categories->findAll();
        $values = [
            'name' => (string) $existingProduct['name'],
            'description' => (string) ($existingProduct['description'] ?? ''),
            'price' => (string) $existingProduct['price'],
            'category_id' => $existingProduct['category_id'] === null
                ? ''
                : (string) $existingProduct['category_id'],
        ];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $existingProduct['image_url'] = $this->safeImageName($existingProduct['image'] ?? null);
            $this->render('edit', [
                'product' => $existingProduct,
                'values' => $values,
                'categories' => $categories,
            ]);
            return;
        }

        $values = $this->submittedValues();
        [$product, $errors] = $this->validateValues($values);
        if ($errors !== []) {
            $this->setFlash('error', $errors[0]);
            $existingProduct['image_url'] = $this->safeImageName($existingProduct['image'] ?? null);
            $this->render('edit', [
                'product' => $existingProduct,
                'values' => $values,
                'categories' => $categories,
            ]);
            return;
        }

        [$newImageName, $uploadError] = $this->receiveImage();
        if ($uploadError !== null) {
            $this->setFlash('error', $uploadError);
            $existingProduct['image_url'] = $this->safeImageName($existingProduct['image'] ?? null);
            $this->render('edit', [
                'product' => $existingProduct,
                'values' => $values,
                'categories' => $categories,
            ]);
            return;
        }

        $oldImageName = $existingProduct['image'] ?? null;
        $product['image'] = $newImageName ?? $oldImageName;

        try {
            $this->products->update($id, $product);
        } catch (PDOException $exception) {
            if (!$this->removeStoredImage($newImageName)) {
                error_log('A replacement image could not be removed after product update failed.');
            }
            error_log('Product update failed: ' . $exception->getMessage());
            $this->setFlash('error', 'Could not update the product. Please try again.');
            $existingProduct['image_url'] = $this->safeImageName($oldImageName);
            $this->render('edit', [
                'product' => $existingProduct,
                'values' => $values,
                'categories' => $categories,
            ]);
            return;
        }

        if ($newImageName !== null && $oldImageName !== $newImageName) {
            if (!$this->removeStoredImage($oldImageName)) {
                $this->setFlash('error', 'Product updated, but the previous image could not be removed.');
                $this->redirectToProducts();
                return;
            }
        }

        $this->setFlash('success', 'Product updated successfully.');
        $this->redirectToProducts();
    }

    private function view(): void
    {
        $id = $this->requestedId();
        $product = $id === null ? null : $this->products->findById($id);

        if ($product === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirectToProducts();
            return;
        }

        $product['image_url'] = $this->safeImageName($product['image'] ?? null);
        $this->render('view', ['product' => $product]);
    }

    private function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlash('error', 'Products must be deleted using the form.');
            $this->redirectToProducts();
            return;
        }

        $id = $this->requestedId();
        if ($id === null) {
            $this->setFlash('error', 'Invalid product ID.');
            $this->redirectToProducts();
            return;
        }

        $product = $this->products->findById($id);
        if ($product === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirectToProducts();
            return;
        }

        try {
            if (!$this->products->delete($id)) {
                $this->setFlash('error', 'Product not found.');
                $this->redirectToProducts();
                return;
            }
        } catch (PDOException $exception) {
            error_log('Product deletion failed: ' . $exception->getMessage());
            $this->setFlash('error', 'Could not delete the product. Please try again.');
            $this->redirectToProducts();
            return;
        }

        $imageRemoved = $this->removeStoredImage($product['image'] ?? null);
        if (!$imageRemoved) {
            $this->setFlash('error', 'Product deleted, but its image could not be removed.');
            $this->redirectToProducts();
            return;
        }
        $this->setFlash('success', 'Product deleted successfully.');
        $this->redirectToProducts();
    }

    private function validateValues(array $values): array
    {
        $errors = [];
        $name = trim($values['name']);
        $description = trim($values['description']);
        $price = trim($values['price']);
        $categoryValue = trim($values['category_id']);
        $categoryId = null;

        if ($name === '') {
            $errors[] = 'Product name is required.';
        } elseif ($this->characterLength($name) > 150) {
            $errors[] = 'Product name must be 150 characters or fewer.';
        }

        if (!preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $price)) {
            $errors[] = 'Enter a valid price with up to two decimal places.';
        }

        if ($categoryValue !== '') {
            $validatedCategoryId = filter_var(
                $categoryValue,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );
            if ($validatedCategoryId === false
                || $this->categories->findById($validatedCategoryId) === null) {
                $errors[] = 'Choose a valid category, or select No category.';
            } else {
                $categoryId = $validatedCategoryId;
            }
        }

        return [
            [
                'name' => $name,
                'description' => $description === '' ? null : $description,
                'price' => $price,
                'category_id' => $categoryId,
            ],
            $errors,
        ];
    }

    private function receiveImage(): array
    {
        if (!isset($_FILES['image']) || !is_array($_FILES['image'])) {
            return [null, null];
        }

        $file = $_FILES['image'];
        $uploadError = $file['error'] ?? null;
        if (!is_int($uploadError)) {
            return [null, 'The image upload request is invalid. Please select the image again.'];
        }
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if ($uploadError !== UPLOAD_ERR_OK) {
            return [null, $this->uploadErrorMessage($uploadError)];
        }

        $temporaryPath = $file['tmp_name'] ?? '';
        $originalName = $file['name'] ?? null;
        if (!is_string($temporaryPath) || !is_string($originalName)
            || !is_uploaded_file($temporaryPath)) {
            return [null, 'The image upload could not be verified. Please select it again.'];
        }

        $actualSize = @filesize($temporaryPath);
        if ($actualSize === false) {
            error_log('Could not inspect the uploaded product image size.');
            return [null, 'The image size could not be verified. Please select it again.'];
        }
        if ($actualSize < 1) {
            return [null, 'Choose a non-empty image.'];
        }
        if ($actualSize > self::MAX_IMAGE_SIZE) {
            return [null, 'Images must be smaller than or equal to 2 MB.'];
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedTypes = [
            'jpg' => ['mime' => 'image/jpeg', 'stored_extension' => 'jpg'],
            'jpeg' => ['mime' => 'image/jpeg', 'stored_extension' => 'jpg'],
            'png' => ['mime' => 'image/png', 'stored_extension' => 'png'],
            'gif' => ['mime' => 'image/gif', 'stored_extension' => 'gif'],
        ];
        if (!isset($allowedTypes[$extension])) {
            return [null, 'Choose a JPEG, PNG, or GIF image.'];
        }

        if (!function_exists('finfo_open')) {
            error_log('Image upload failed because the Fileinfo extension is unavailable.');
            return [null, 'Image validation is unavailable. Please contact the site administrator.'];
        }

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($fileInfo === false) {
            error_log('Image upload failed because the Fileinfo extension is unavailable.');
            return [null, 'Image validation is unavailable. Please contact the site administrator.'];
        }
        $mimeType = finfo_file($fileInfo, $temporaryPath);
        finfo_close($fileInfo);

        if ($mimeType !== $allowedTypes[$extension]['mime']) {
            return [null, 'The image content does not match its file extension.'];
        }

        $dimensions = @getimagesize($temporaryPath);
        if ($dimensions === false
            || !isset($dimensions['mime'])
            || $dimensions['mime'] !== $allowedTypes[$extension]['mime']) {
            return [null, 'The uploaded file is not a valid JPEG, PNG, or GIF image.'];
        }
        if (!is_dir($this->uploadDirectory) || !is_writable($this->uploadDirectory)) {
            error_log('Product upload directory is missing or not writable.');
            return [null, 'Images cannot be saved right now. Please contact the site administrator.'];
        }

        $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$extension]['stored_extension'];
        $destination = $this->uploadDirectory . DIRECTORY_SEPARATOR . $imageName;
        if (!@move_uploaded_file($temporaryPath, $destination)) {
            error_log('Could not move an uploaded product image into the uploads directory.');
            return [null, 'The image could not be saved. Please try again.'];
        }

        return [$imageName, null];
    }

    private function uploadErrorMessage(int $error): string
    {
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            return 'Images must be smaller than or equal to 2 MB.';
        }

        if ($error === UPLOAD_ERR_NO_TMP_DIR || $error === UPLOAD_ERR_CANT_WRITE) {
            error_log('PHP could not access its temporary upload storage.');
        }

        return 'The image upload failed. Please try again.';
    }

    private function safeImageName($imageName): ?string
    {
        if (!is_string($imageName)
            || !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|gif)\z/', $imageName)) {
            return null;
        }

        return $imageName;
    }

    private function removeStoredImage($imageName): bool
    {
        $safeImageName = $this->safeImageName($imageName);
        if ($safeImageName === null) {
            return true;
        }

        $path = $this->uploadDirectory . DIRECTORY_SEPARATOR . $safeImageName;
        if (is_file($path) && (!is_writable($path) || !@unlink($path))) {
            error_log('Could not remove product image ' . $safeImageName . '.');
            return false;
        }

        return true;
    }

    private function pageUrl(int $page, string $search, string $categoryId): string
    {
        $parameters = ['route' => 'products', 'page' => $page];
        if ($search !== '') {
            $parameters['search'] = $search;
        }
        if ($categoryId !== '') {
            $parameters['category_id'] = $categoryId;
        }

        return 'index.php?' . http_build_query($parameters);
    }

    private function requestedId(): ?int
    {
        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        return $id === false || $id === null ? null : $id;
    }

    private function emptyValues(): array
    {
        return [
            'name' => '',
            'description' => '',
            'price' => '',
            'category_id' => '',
        ];
    }

    private function submittedValues(): array
    {
        $values = [];
        foreach ($this->emptyValues() as $key => $default) {
            $values[$key] = isset($_POST[$key]) && is_string($_POST[$key])
                ? $_POST[$key]
                : $default;
        }

        return $values;
    }

    private function characterLength(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }

        $characters = preg_match_all('/./us', $value);

        return $characters === false ? strlen($value) : $characters;
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private function redirectToProducts(): void
    {
        header('Location: index.php?route=products', true, 303);
        exit;
    }

    private function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $escape = static function ($value): string {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $csrfToken = $_SESSION['csrf_token'] ?? '';

        ob_start();
        require __DIR__ . '/../views/products/' . $template . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }
}
