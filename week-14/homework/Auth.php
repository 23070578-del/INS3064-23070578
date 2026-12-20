<?php

declare(strict_types=1);

class Auth
{
    private const REMEMBER_COOKIE = 'remember_me';
    private const REMEMBER_LIFETIME = 2592000;
    private const SESSION_LIFETIME = 1800;

    private UserModel $users;

    public function __construct(UserModel $users)
    {
        $this->users = $users;
    }

    public function check(): bool
    {
        $userId = filter_var(
            $_SESSION['user_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $username = $_SESSION['username'] ?? null;

        if ($userId !== false && $userId !== null && is_string($username) && $username !== '') {
            $lastActivity = filter_var(
                $_SESSION['last_activity'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );
            if ($lastActivity !== false && $lastActivity !== null
                && time() - $lastActivity > self::SESSION_LIFETIME) {
                unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['last_activity']);
                $this->clearRememberCookie();
                return false;
            }
            $_SESSION['last_activity'] = time();
            return true;
        }

        unset($_SESSION['user_id'], $_SESSION['username']);

        return $this->validateRememberMe();
    }

    public function user(): ?array
    {
        if (!$this->check()) {
            return null;
        }

        return [
            'id' => (int) $_SESSION['user_id'],
            'username' => (string) $_SESSION['username'],
        ];
    }

    public function login(array $user, bool $remember = false): void
    {
        $userId = (int) $user['id'];
        session_regenerate_id(true);

        if ($remember) {
            $this->rememberMe($userId);
        } else {
            $this->users->clearRememberToken($userId);
            $this->clearRememberCookie();
        }

        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public function logout(): bool
    {
        $cleared = true;
        $userId = filter_var(
            $_SESSION['user_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $cookieToken = $_COOKIE[self::REMEMBER_COOKIE] ?? null;

        try {
            if ($userId !== false && $userId !== null) {
                $this->users->clearRememberToken($userId);
            }
            if (is_string($cookieToken) && preg_match('/\A[a-f0-9]{64}\z/', $cookieToken)) {
                $this->users->clearRememberTokenByHash(hash('sha256', $cookieToken));
            }
        } catch (PDOException $exception) {
            error_log('Could not clear a remembered login during logout: ' . $exception->getMessage());
            $cleared = false;
        }

        $this->clearRememberCookie();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parameters = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $parameters['path'],
                'domain' => $parameters['domain'],
                'secure' => $parameters['secure'],
                'httponly' => $parameters['httponly'],
                'samesite' => $parameters['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
        session_id('');

        return $cleared;
    }

    public function rememberMe(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $this->users->setRememberToken($userId, $tokenHash);

        setcookie(self::REMEMBER_COOKIE, $token, [
            'expires' => time() + self::REMEMBER_LIFETIME,
            'path' => $this->cookiePath(),
            'secure' => $this->isSecureContext(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public function validateRememberMe(): bool
    {
        $token = $_COOKIE[self::REMEMBER_COOKIE] ?? null;
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            if ($token !== null) {
                $this->clearRememberCookie();
            }

            return false;
        }

        $user = $this->users->findByRememberToken(hash('sha256', $token));
        if ($user === null) {
            $this->clearRememberCookie();

            return false;
        }

        session_regenerate_id(true);
        $this->rememberMe((int) $user['id']);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return true;
    }

    private function clearRememberCookie(): void
    {
        setcookie(self::REMEMBER_COOKIE, '', [
            'expires' => time() - 42000,
            'path' => $this->cookiePath(),
            'secure' => $this->isSecureContext(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::REMEMBER_COOKIE]);
    }

    private function cookiePath(): string
    {
        $scriptName = isset($_SERVER['SCRIPT_NAME']) && is_string($_SERVER['SCRIPT_NAME'])
            ? $_SERVER['SCRIPT_NAME']
            : '';
        $directory = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        return $directory === '' || $directory === '.' ? '/' : $directory;
    }

    private function isSecureContext(): bool
    {
        return isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    }
}
