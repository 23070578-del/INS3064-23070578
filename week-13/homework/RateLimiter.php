<?php

declare(strict_types=1);

class RateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_SECONDS = 900;

    private string $directory;

    public function __construct(?string $directory = null)
    {
        $this->directory = $directory ?? dirname(__DIR__, 2) . '/storage/ratelimit';
    }

    public function getRemainingMinutes(string $ipAddress): int
    {
        $attempts = $this->readAttempts($ipAddress);
        if ($attempts === []) {
            return 0;
        }

        $now = time();
        $attempts = $this->removeExpired($attempts, $now);
        if (count($attempts) < self::MAX_ATTEMPTS) {
            return 0;
        }

        $oldest = min($attempts);
        return max(1, (int) ceil(($oldest + self::WINDOW_SECONDS - $now) / 60));
    }

    public function isBlocked(string $ipAddress): bool
    {
        return $this->getRemainingMinutes($ipAddress) > 0;
    }

    public function recordFailure(string $ipAddress): void
    {
        $now = time();
        $attempts = $this->removeExpired($this->readAttempts($ipAddress), $now);
        $attempts[] = $now;

        $path = $this->filePath($ipAddress);
        if ($path === null) {
            return;
        }

        $this->ensureDirectory();
        $handle = @fopen($path, 'c');
        if ($handle === false) {
            error_log('Rate limiter could not open its attempt counter.');
            return;
        }

        if (flock($handle, LOCK_EX)) {
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, implode("\n", array_slice($attempts, -self::MAX_ATTEMPTS)));
            fflush($handle);
            flock($handle, LOCK_UN);
        }
        fclose($handle);
    }

    public function reset(string $ipAddress): void
    {
        $path = $this->filePath($ipAddress);
        if ($path !== null && is_file($path)) {
            @unlink($path);
        }
    }

    public function clientIp(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        return is_string($ip) && $ip !== '' ? $ip : 'unknown';
    }

    private function readAttempts(string $ipAddress): array
    {
        $path = $this->filePath($ipAddress);
        if ($path === null || !is_file($path) || !is_readable($path)) {
            return [];
        }

        $handle = @fopen($path, 'r');
        if ($handle === false) {
            return [];
        }

        $content = '';
        if (flock($handle, LOCK_SH)) {
            $content = stream_get_contents($handle);
            flock($handle, LOCK_UN);
        }
        fclose($handle);

        $attempts = [];
        foreach (preg_split('/\R/', trim((string) $content)) ?: [] as $timestamp) {
            if (ctype_digit($timestamp)) {
                $attempts[] = (int) $timestamp;
            }
        }

        return $this->removeExpired($attempts, time());
    }

    private function removeExpired(array $attempts, int $now): array
    {
        return array_values(array_filter(
            $attempts,
            static fn(int $timestamp): bool => $timestamp > $now - self::WINDOW_SECONDS
        ));
    }

    private function ensureDirectory(): void
    {
        if (!is_dir($this->directory)) {
            @mkdir($this->directory, 0700, true);
        }
    }

    private function filePath(string $ipAddress): ?string
    {
        $this->ensureDirectory();
        if (!is_dir($this->directory) || !is_writable($this->directory)) {
            error_log('Rate-limit storage directory is unavailable.');
            return null;
        }

        $safeName = hash('sha256', $ipAddress);
        $path = $this->directory . DIRECTORY_SEPARATOR . $safeName . '.tmp';
        $realDirectory = realpath($this->directory);
        if ($realDirectory === false) {
            return null;
        }

        return $realDirectory . DIRECTORY_SEPARATOR . $safeName . '.tmp';
    }
}
