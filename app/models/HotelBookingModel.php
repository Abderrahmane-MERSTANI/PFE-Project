<?php

declare(strict_types=1);

class HotelBookingModel
{
    public function create(
        int $userId,
        string $hotel,
        string $city,
        string $checkIn,
        string $checkOut,
        int $guests,
        string $roomType,
        string $notes
    ): int {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO hotel_bookings (user_id, hotel_name, city, check_in, check_out, guests, room_type, notes)
             VALUES (:user_id, :hotel_name, :city, :check_in, :check_out, :guests, :room_type, :notes)'
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':hotel_name' => $hotel,
            ':city' => $city,
            ':check_in' => $checkIn,
            ':check_out' => $checkOut,
            ':guests' => $guests,
            ':room_type' => $roomType,
            ':notes' => $notes,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function forUser(int $userId, int $limit = 12): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, hotel_name, city, check_in, check_out, guests, room_type, notes, created_at
             FROM hotel_bookings
             WHERE user_id = :user_id
             ORDER BY created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function deleteForUser(int $id, int $userId): bool
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM hotel_bookings WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
        ]);

        return $stmt->rowCount() > 0;
    }
}
