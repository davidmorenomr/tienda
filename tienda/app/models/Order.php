<?php

require_once __DIR__ . '/../config/db.php';

class Order
{
    public int $id;
    public int $user_id;
    public string $fecha;

    public static function create(int $user_id): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO pedidos (user_id, fecha)
            VALUES (:u, NOW())
        ");
        $stmt->execute([':u' => $user_id]);

        return (int)$pdo->lastInsertId();
    }

    public static function getByUser(int $user_id): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE user_id = :u ORDER BY fecha DESC");
        $stmt->execute([':u' => $user_id]);
        return $stmt->fetchAll();
    }
}
