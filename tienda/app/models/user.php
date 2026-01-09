<?php

require_once __DIR__ . '/../config/db.php';

class User
{
    public $id;
    public $username;
    public $password;
    public $role;

    private static function map(array $row): User
    {
        $u = new User();
        $u->id = (int)$row['id'];
        $u->username = $row['username'];
        $u->password = $row['password'];
        $u->role = $row['role'];
        return $u;
    }

    /** Obtener todos los usuarios */
    public static function getAll(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM users ORDER BY id DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($r) => self::map($r), $rows);
    }

    /** Buscar usuario por ID */
    public static function findById(int $id): ?User
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::map($row) : null;
    }

    /** Buscar usuario por nombre */
    public static function findByUsername($username): ?User
    {
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::map($row) : null;
    }

    /** Crear usuario */
    public static function create(string $username, string $password, string $role): bool
    {
        $db = Database::getConnection();

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("
            INSERT INTO users (username, password, role)
            VALUES (:u, :p, :r)
        ");

        return $stmt->execute([
            'u' => $username,
            'p' => $hash,
            'r' => $role
        ]);
    }

    /** Actualizar usuario */
    public static function update(int $id, string $username, ?string $password, string $role): bool
    {
        $db = Database::getConnection();

        if ($password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("
                UPDATE users
                SET username = :u, password = :p, role = :r
                WHERE id = :id
            ");
            return $stmt->execute([
                'u' => $username,
                'p' => $hash,
                'r' => $role,
                'id' => $id
            ]);
        } else {
            $stmt = $db->prepare("
                UPDATE users
                SET username = :u, role = :r
                WHERE id = :id
            ");
            return $stmt->execute([
                'u' => $username,
                'r' => $role,
                'id' => $id
            ]);
        }
    }

    /** Eliminar usuario */
    public static function delete(int $id): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
