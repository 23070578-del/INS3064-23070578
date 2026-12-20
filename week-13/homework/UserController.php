<?php

declare(strict_types=1);

class UserController
{
    private UserModel $users;
    private Auth $auth;

    public function __construct(UserModel $users, Auth $auth)
    {
        $this->users = $users;
        $this->auth = $auth;
    }

    public function dispatch(): void
    {
        $action = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'profile';

        if ($action === 'logout') {
            $this->logout();
            return;
        }
        if ($action === 'change-password') {
            $this->changePassword();
            return;
        }
        if ($action === 'profile') {
            $this->profile();
            return;
        }

        http_response_code(404);
        $this->setFlash('error', 'The requested account page was not found.');
        $this->redirectToProfile();
    }

    private function profile(): void
    {
        $sessionUser = $this->auth->user();
        if ($sessionUser === null) {
            $this->redirectToLogin();
        }

        $user = $this->users->findById((int) $sessionUser['id']);
        if ($user === null) {
            $this->logoutWithError('Your account could not be found. Please sign in again.');
        }

        $email = (string) $user['email'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = strtolower(trim($this->postString('email')));
            if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false
                || strlen($email) > 254) {
                $this->setFlash('error', 'Enter a valid email address.');
                $this->render('profile', ['user' => $user, 'email' => $email]);
                return;
            }
            if ($this->users->emailExists($email, (int) $user['id'])) {
                $this->setFlash('error', 'That email address is already used by another account.');
                $this->render('profile', ['user' => $user, 'email' => $email]);
                return;
            }

            try {
                $this->users->updateEmail((int) $user['id'], $email);
            } catch (PDOException $exception) {
                error_log('Profile email update failed: ' . $exception->getMessage());
                $this->setFlash('error', 'Your email address could not be updated. Please try again.');
                $this->render('profile', ['user' => $user, 'email' => $email]);
                return;
            }

            $this->setFlash('success', 'Email address updated successfully.');
            $this->redirectToProfile();
        }

        $this->render('profile', ['user' => $user, 'email' => $email]);
    }

    private function changePassword(): void
    {
        $sessionUser = $this->auth->user();
        if ($sessionUser === null) {
            $this->redirectToLogin();
        }
        $user = $this->users->findByUsernameOrEmail((string) $sessionUser['username']);
        if ($user === null) {
            $this->logoutWithError('Your account could not be found. Please sign in again.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('change-password');
            return;
        }

        $currentPassword = $this->postString('current_password');
        $newPassword = $this->postString('new_password');
        $confirmation = $this->postString('confirm_password');
        if (!password_verify($currentPassword, (string) $user['password'])) {
            $this->setFlash('error', 'Current password is incorrect.');
            $this->render('change-password');
            return;
        }
        if ($this->characterLength($newPassword) < 8) {
            $this->setFlash('error', 'New password must contain at least 8 characters.');
            $this->render('change-password');
            return;
        }
        if ($newPassword !== $confirmation) {
            $this->setFlash('error', 'New password and confirmation do not match.');
            $this->render('change-password');
            return;
        }

        try {
            $this->users->updatePassword(
                (int) $user['id'],
                password_hash($newPassword, PASSWORD_DEFAULT)
            );
        } catch (PDOException $exception) {
            error_log('Password update failed: ' . $exception->getMessage());
            $this->setFlash('error', 'Your password could not be updated. Please try again.');
            $this->render('change-password');
            return;
        }

        $this->setFlash('success', 'Password changed successfully.');
        $this->redirectToProfile();
    }

    private function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlash('error', 'Use the sign-out form to log out.');
            $this->redirectToProfile();
        }

        $rememberTokenCleared = $this->auth->logout();
        session_start();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['flash'] = [
            'type' => $rememberTokenCleared ? 'success' : 'error',
            'message' => $rememberTokenCleared
                ? 'You have been logged out.'
                : 'You have been logged out, but the remembered login could not be cleared.',
        ];
        $this->redirectToLogin();
    }

    private function postString(string $key): string
    {
        return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
    }

    private function characterLength(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }

        $length = preg_match_all('/./us', $value);

        return $length === false ? strlen($value) : $length;
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    private function redirectToProfile(): void
    {
        header('Location: index.php?route=user&action=profile', true, 303);
        exit;
    }

    private function redirectToLogin(): void
    {
        header('Location: index.php?route=auth&action=login', true, 303);
        exit;
    }

    private function logoutWithError(string $message): void
    {
        $this->auth->logout();
        session_start();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $this->setFlash('error', $message);
        $this->redirectToLogin();
    }

    private function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $escape = static function ($value): string {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $currentUser = $this->auth->user();
        $pageTitle = $template === 'profile' ? 'Profile' : 'Change Password';

        ob_start();
        require dirname(__DIR__) . '/views/user/' . $template . '.php';
        $content = ob_get_clean();

        require dirname(__DIR__, 2) . '/views/layout.php';
    }
}
