<?php

declare(strict_types=1);

class AuthController
{
    private UserModel $users;
    private Auth $auth;
    private RateLimiter $rateLimiter;

    public function __construct(UserModel $users, Auth $auth, ?RateLimiter $rateLimiter = null)
    {
        $this->users = $users;
        $this->auth = $auth;
        $this->rateLimiter = $rateLimiter ?? new RateLimiter();
    }

    public function dispatch(): void
    {
        if ($this->auth->check()) {
            $this->redirectToDashboard();
        }

        $action = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'login';

        if ($action === 'register') {
            $this->register();
            return;
        }
        if ($action === 'login') {
            $this->login();
            return;
        }

        http_response_code(404);
        $this->render('login', ['values' => ['login' => '']]);
    }

    private function login(): void
    {
        $values = ['login' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ipAddress = $this->rateLimiter->clientIp();
            if ($this->rateLimiter->isBlocked($ipAddress)) {
                $minutes = $this->rateLimiter->getRemainingMinutes($ipAddress);
                $this->setFlash(
                    'error',
                    'Too many login attempts. Please try again in ' . $minutes . ' minutes.'
                );
                $this->render('login', ['values' => $values]);
                return;
            }

            $identifier = $this->postString('login');
            $password = $this->postString('password');
            $values['login'] = trim($identifier);

            if ($values['login'] === '' || $password === '') {
                $this->setFlash('error', 'Enter your username or email and password.');
                $this->rateLimiter->recordFailure($ipAddress);
                $this->render('login', ['values' => $values]);
                return;
            }

            $user = $this->users->findByUsernameOrEmail($values['login']);
            if ($user === null || !password_verify($password, (string) $user['password'])) {
                $this->setFlash('error', 'Invalid username/email or password.');
                $this->rateLimiter->recordFailure($ipAddress);
                $this->render('login', ['values' => $values]);
                return;
            }

            $remember = isset($_POST['remember_me'])
                && is_string($_POST['remember_me'])
                && $_POST['remember_me'] === '1';
            $this->rateLimiter->reset($ipAddress);
            $this->auth->login($user, $remember);
            $this->setFlash('success', 'Welcome back, ' . (string) $user['username'] . '.');
            $this->redirectToDashboard();
        }

        $this->render('login', ['values' => $values]);
    }

    private function register(): void
    {
        $values = ['username' => '', 'email' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($this->postString('username'));
            $email = strtolower(trim($this->postString('email')));
            $password = $this->postString('password');
            $confirmation = $this->postString('confirm_password');
            $values = ['username' => $username, 'email' => $email];
            $errors = [];

            if ($username === '') {
                $errors[] = 'Username is required.';
            } elseif (strlen($username) > 50 || preg_match('/[\x00-\x1F\x7F]/', $username)) {
                $errors[] = 'Username must be 50 characters or fewer and cannot contain control characters.';
            }
            if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false
                || strlen($email) > 254) {
                $errors[] = 'Enter a valid email address.';
            }
            if ($password === '') {
                $errors[] = 'Password is required.';
            } elseif ($this->characterLength($password) < 8) {
                $errors[] = 'Password must contain at least 8 characters.';
            }
            if ($confirmation === '') {
                $errors[] = 'Confirm your password.';
            } elseif ($password !== $confirmation) {
                $errors[] = 'Passwords do not match.';
            }

            if ($errors === [] && $this->users->usernameExists($username)) {
                $errors[] = 'That username is already registered.';
            }
            if ($errors === [] && $this->users->emailExists($email)) {
                $errors[] = 'That email address is already registered.';
            }

            if ($errors !== []) {
                $this->setFlash('error', $errors[0]);
                $this->render('register', ['values' => $values]);
                return;
            }

            try {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $this->users->create($username, $email, $passwordHash);
            } catch (PDOException $exception) {
                error_log('User registration failed: ' . $exception->getMessage());
                $this->setFlash(
                    'error',
                    'The username or email may already be registered. Please check and try again.'
                );
                $this->render('register', ['values' => $values]);
                return;
            }

            $this->setFlash('success', 'Registration successful. You can now sign in.');
            header('Location: index.php?route=auth&action=login', true, 303);
            exit;
        }

        $this->render('register', ['values' => $values]);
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

    private function redirectToDashboard(): void
    {
        header('Location: index.php?route=dashboard', true, 303);
        exit;
    }

    private function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $escape = static function ($value): string {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $currentUser = $this->auth->user();
        $pageTitle = $template === 'register' ? 'Register' : 'Login';

        ob_start();
        require dirname(__DIR__) . '/views/auth/' . $template . '.php';
        $content = ob_get_clean();

        require dirname(__DIR__, 2) . '/views/layout.php';
    }
}
