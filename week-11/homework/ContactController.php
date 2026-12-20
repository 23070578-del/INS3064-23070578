<?php

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    // Display all contacts
    public function index(): void
    {
        $contacts = $this->contactModel->getAll();

        $this->render('contacts/index', [
            'title' => 'Contact Manager',
            'contacts' => $contacts
        ]);
    }

    // Display the create form
    public function create(): void
    {
        $this->render('contacts/create', [
            'title' => 'Add New Contact',
            'errors' => [],
            'old' => []
        ]);
    }

    // Save a new contact
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?route=create');
            exit;
        }

        $data = $this->getFormData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->render('contacts/create', [
                'title' => 'Add New Contact',
                'errors' => $errors,
                'old' => $data
            ]);
            return;
        }

        $this->contactModel->create($data);

        header('Location: ?route=index&success=created');
        exit;
    }

    // Display the edit form
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $contact = $this->contactModel->getById($id);

        if (!$contact) {
            $this->showNotFound();
            return;
        }

        $this->render('contacts/edit', [
            'title' => 'Edit Contact',
            'contact' => $contact,
            'errors' => []
        ]);
    }

    // Update an existing contact
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?route=index');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $contact = $this->contactModel->getById($id);

        if (!$contact) {
            $this->showNotFound();
            return;
        }

        $data = $this->getFormData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $contact = array_merge($contact, $data);

            $this->render('contacts/edit', [
                'title' => 'Edit Contact',
                'contact' => $contact,
                'errors' => $errors
            ]);
            return;
        }

        $this->contactModel->update($id, $data);

        header('Location: ?route=index&success=updated');
        exit;
    }

    // Delete a contact
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?route=index');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->contactModel->delete($id);
        }

        header('Location: ?route=index&success=deleted');
        exit;
    }

    // Get submitted form data
    private function getFormData(): array
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'group_name' => trim($_POST['group_name'] ?? ''),
            'notes' => trim($_POST['notes'] ?? '')
        ];
    }

    // Validate contact data
    private function validate(array $data): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors[] = 'Name is required.';
        }

        if (
            $data['email'] !== '' &&
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Please enter a valid email address.';
        }

        return $errors;
    }

    // Load a view inside the main layout
    private function render(string $view, array $data = []): void
    {
        extract($data);

        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    private function showNotFound(): void
    {
        http_response_code(404);

        $this->render('contacts/index', [
            'title' => 'Contact Not Found',
            'contacts' => [],
            'message' => 'The requested contact was not found.'
        ]);
    }
}
