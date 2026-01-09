<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

include __DIR__ . '/../app/views/layout/header.php';
?>

<h1>Panel de administración</h1>

<ul>
    <li><a href="usuarios.php">Gestionar usuarios</a></li>
    <li><a href="productos_admin.php">Gestionar productos</a></li>
</ul>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>
