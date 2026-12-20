<?php

declare(strict_types=1);

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ensureTable(): void
    {
        $statement = $this->pdo->prepare(
            'CREATE TABLE IF NOT EXISTS users (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                username VARCHAR(50) NOT NULL,
                email VARCHAR(254) NOT NULL,
                password VARCHAR(255) NOT NULL,
                remember_token CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                UNIQUE KEY uq_users_username (username),
                UNIQUE KEY uq_users_email (email),
                UNIQUE KEY uq_users_remember_token (remember_token)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
        $statement->execute();
    }

    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, username, email, password, remember_token, created_at
             FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $statement->execute([
            'username' => $identifier,
            'email' => $identifier,
        ]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, username, email, created_at
             FROM users
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function findByRememberToken(string $tokenHash): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, username
             FROM users
             WHERE remember_token = :remember_token
             LIMIT 1'
        );
        $statement->execute(['remember_token' => $tokenHash]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function usernameExists(string $username, ?int $exceptUserId = null): bool
    {
        $sql = 'SELECT 1 FROM users WHERE username = :username';
        $parameters = ['username' => $username];
        if ($exceptUserId !== null) {
            $sql .= ' AND id <> :except_user_id';
            $parameters['except_user_id'] = $exceptUserId;
        }

        $statement = $this->pdo->prepare($sql . ' LIMIT 1');
        $statement->execute($parameters);

        return $statement->fetchColumn() !== false;
    }

    public function emailExists(string $email, ?int $exceptUserId = null): bool
    {
        $sql = 'SELECT 1 FROM users WHERE email = :email';
        $parameters = ['email' => $email];
        if ($exceptUserId !== null) {
            $sql .= ' AND id <> :except_user_id';
            $parameters['except_user_id'] = $exceptUserId;
        }

        $statement = $this->pdo->prepare($sql . ' LIMIT 1');
        $statement->execute($parameters);

        return $statement->fetchColumn() !== false;
    }

    public function create(string $username, string $email, string $passwordHash): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (username, email, password)
             VALUES (:username, :email, :password)'
        );
        $statement->execute([
            'username' => $username,
            'email' => $email,
            'password' => $passwordHash,
        ]);
    }

    public function updateEmail(int $id, string $email): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users
             SET email = :email
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'email' => $email,
        ]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users
             SET password = :password
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'password' => $passwordHash,
        ]);
    }

    public function setRememberToken(int $id, string $tokenHash): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users
             SET remember_token = :remember_token
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'remember_token' => $tokenHash,
        ]);
    }

    public function clearRememberToken(int $id): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users
             SET remember_token = NULL
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    public function clearRememberTokenByHash(string $tokenHash): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users
             SET remember_token = NULL
             WHERE remember_token = :remember_token'
        );
        $statement->execute(['remember_token' => $tokenHash]);
    }
}
