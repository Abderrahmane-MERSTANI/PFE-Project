<?php

declare(strict_types=1);

class UserModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, email, password_hash FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        return $user !== false ? $user : null;
    }

    public function create(string $email, string $password): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO users (email, password_hash) VALUES (:email, :password_hash)'
        );
        $stmt->execute([
            ':email' => $email,
            ':password_hash' => $hash,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function touchLastLogin(int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET last_login_at = NOW() WHERE id = :id'
        );
        $stmt->execute([':id' => $userId]);
    }
}
