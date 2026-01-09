<?php
require_once __DIR__ . '/../app/config/db.php';

try {
    $db = Database::getConnection();

    // Pega aquí el hash EXACTO que te dio test_hash.php
    $newPassword = '$2y$10$7o6VMDesKyPETILSUYB3luiDrOyGDJNYOtyJybX4uhUqPLEYATmaG';

    $stmt = $db->prepare("UPDATE users SET password = :password WHERE username = 'admin'");
    $stmt->execute(['password' => $newPassword]);

    echo "Contraseña actualizada correctamente.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
