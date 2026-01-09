<?php
require_once __DIR__ . '/../app/config/db.php';

try {
    $db = Database::getConnection();

    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $role = 'admin';

    // Verifica si el usuario ya existe
    $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $exists = $stmt->fetchColumn();

    if ($exists) {
        echo "⚠️ El usuario 'admin' ya existe.";
    } else {
        $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
        $stmt->execute([
            'username' => $username,
            'password' => $password,
            'role' => $role
        ]);
        echo "✅ Usuario 'admin' insertado correctamente.";
    }
} catch (PDOException $e) {
    echo "❌ Error de conexión o inserción: " . $e->getMessage();
}
