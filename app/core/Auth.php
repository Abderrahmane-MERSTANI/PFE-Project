<?php

declare(strict_types=1);

class Auth
{
    private static ?string $lastError = null;

    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function userEmail(): string
    {
        return $_SESSION['user']['email'] ?? '';
    }

    public static function attempt(string $email, string $password): bool
    {
        self::$lastError = null;
        $model = new UserModel();
        $email = strtolower(trim($email));

        try {
            $user = $model->findByEmail($email);
        } catch (PDOException $exception) {
            self::$lastError = 'db';
            return false;
        }

        if ($user === null) {
            return false;
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            return false;
        }

        $model->touchLastLogin((int) $user['id']);
        self::login((int) $user['id'], (string) $user['email']);

        return true;
    }

    public static function getLastError(): ?string
    {
        return self::$lastError;
    }

    public static function login(int $userId, string $email): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $userId,
            'email' => $email,
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }
}
