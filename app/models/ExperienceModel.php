<?php

declare(strict_types=1);

class ExperienceModel
{
    public function create(int $userId, string $title, string $location, string $notes, int $rating): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO experiences (user_id, title, location, notes, rating) VALUES (:user_id, :title, :location, :notes, :rating)'
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':title' => $title,
            ':location' => $location,
            ':notes' => $notes,
            ':rating' => $rating,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function forUser(int $userId, int $limit = 12): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, title, location, notes, rating, created_at FROM experiences WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function deleteForUser(int $id, int $userId): bool
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM experiences WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
        ]);

        return $stmt->rowCount() > 0;
    }
}
