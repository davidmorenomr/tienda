<?php

require_once __DIR__ . '/../config/db.php';

class Product
{
    public int $id;
    public string $nombre;
    public float $precio;
    public string $descripcion;
    public string $imagen;

    private static function map(array $data): Product
    {
        $p = new Product();
        $p->id = (int)$data['id'];
        $p->nombre = $data['nombre'];
        $p->precio = (float)$data['precio'];
        $p->descripcion = $data['descripcion'];
        $p->imagen = $data['imagen'];
        return $p;
    }

    public static function getAll(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC");
        return array_map(fn($row) => self::map($row), $stmt->fetchAll());
    }

    public static function findById(int $id): ?Product
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();
        return $data ? self::map($data) : null;
    }

    public static function create(string $nombre, float $precio, string $descripcion, string $imagen): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO productos (nombre, precio, descripcion, imagen)
            VALUES (:n, :p, :d, :i)
        ");
        return $stmt->execute([
            ':n' => $nombre,
            ':p' => $precio,
            ':d' => $descripcion,
            ':i' => $imagen
        ]);
    }

    public static function update(int $id, string $nombre, float $precio, string $descripcion, string $imagen): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE productos
            SET nombre = :n, precio = :p, descripcion = :d, imagen = :i
            WHERE id = :id
        ");
        return $stmt->execute([
            ':n' => $nombre,
            ':p' => $precio,
            ':d' => $descripcion,
            ':i' => $imagen,
            ':id' => $id
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
