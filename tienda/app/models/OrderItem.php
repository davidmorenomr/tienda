<?php

require_once __DIR__ . '/../config/db.php';

class OrderItem
{
    public static function addItem(int $order_id, int $product_id, int $cantidad, float $precio): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO pedido_items (order_id, product_id, cantidad, precio)
            VALUES (:o, :p, :c, :pr)
        ");
        return $stmt->execute([
            ':o' => $order_id,
            ':p' => $product_id,
            ':c' => $cantidad,
            ':pr' => $precio
        ]);
    }

    public static function getItems(int $order_id): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT pi.*, pr.nombre
            FROM pedido_items pi
            JOIN productos pr ON pr.id = pi.product_id
            WHERE order_id = :o
        ");
        $stmt->execute([':o' => $order_id]);
        return $stmt->fetchAll();
    }
}
