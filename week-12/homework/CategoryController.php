<?php

declare(strict_types=1);

class CategoryController
{
    private CategoryModel $categories;

    public function __construct(CategoryModel $categories)
    {
        $this->categories = $categories;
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
        $this->render('index', [
            'categories' => $this->categories->findAll(),
        ]);
    }

    private function create(): void
    {
        $values = ['name' => '', 'description' => ''];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('create', ['values' => $values]);
            return;
        }

        $values = $this->submittedValues();
        $name = trim($values['name']);
        if ($name === '') {
            $this->setFlash('error', 'Category name is required.');
            $this->render('create', ['values' => $values]);
            return;
        }

        try {
            $this->categories->create($name, $this->descriptionValue($values['description']));
        } catch (PDOException $exception) {
            error_log('Category creation failed: ' . $exception->getMessage());
            $this->setFlash('error', 'Could not create the category. It may already exist.');
            $this->render('create', ['values' => $values]);
            return;
        }

        $this->setFlash('success', 'Category created successfully.');
        $this->redirect();
    }

    private function edit(): void
    {
        $id = $this->requestedId();
        if ($id === null) {
            $this->setFlash('error', 'Invalid category ID.');
            $this->redirect();
            return;
        }

        $category = $this->categories->findById($id);
        if ($category === null) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect();
            return;
        }

        $values = [
            'name' => (string) $category['name'],
            'description' => (string) ($category['description'] ?? ''),
        ];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('edit', ['category' => $category, 'values' => $values]);
            return;
        }

        $values = $this->submittedValues();
        $name = trim($values['name']);
        if ($name === '') {
            $this->setFlash('error', 'Category name is required.');
            $this->render('edit', ['category' => $category, 'values' => $values]);
            return;
        }

        try {
            $this->categories->update($id, $name, $this->descriptionValue($values['description']));
        } catch (PDOException $exception) {
            error_log('Category update failed: ' . $exception->getMessage());
            $this->setFlash('error', 'Could not update the category. It may already exist.');
            $this->render('edit', ['category' => $category, 'values' => $values]);
            return;
        }

        $this->setFlash('success', 'Category updated successfully.');
        $this->redirect();
    }

    private function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlash('error', 'Categories must be deleted using the form.');
            $this->redirect();
            return;
        }

        $id = $this->requestedId();
        if ($id === null) {
            $this->setFlash('error', 'Invalid category ID.');
            $this->redirect();
            return;
        }

        try {
            if (!$this->categories->delete($id)) {
                $this->setFlash('error', 'Category not found.');
                $this->redirect();
                return;
            }
        } catch (PDOException $exception) {
            error_log('Category deletion failed: ' . $exception->getMessage());
            $this->setFlash('error', 'Could not delete the category.');
            $this->redirect();
            return;
        }

        $this->setFlash('success', 'Category deleted successfully.');
        $this->redirect();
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

    private function submittedValues(): array
    {
        return [
            'name' => isset($_POST['name']) && is_string($_POST['name']) ? $_POST['name'] : '',
            'description' => isset($_POST['description']) && is_string($_POST['description'])
                ? $_POST['description']
                : '',
        ];
    }

    private function descriptionValue(string $description): ?string
    {
        $description = trim($description);

        return $description === '' ? null : $description;
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private function redirect(): void
    {
        header('Location: index.php');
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
        require __DIR__ . '/../views/categories/' . $template . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }
}
