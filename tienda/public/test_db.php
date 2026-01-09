<?php
try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1:3307;dbname=tienda;charset=utf8mb4",
        "tienda_user",
        "tienda123"
    );
    echo "Conexión OK ✅";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
