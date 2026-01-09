<?php
session_start();
?>

<?php include __DIR__ . '/../app/views/layout/header.php'; ?>

<h1>Bienvenido a la tienda de zapatillas</h1>

<?php if (!isset($_SESSION['user_id'])): ?>
    <p>Debes iniciar sesión para ver los productos.</p>
    <a href="login.php">Iniciar sesión</a> |
    <a href="register.php">Registrarse</a>
<?php else: ?>
    <p>Hola, <?= htmlspecialchars($_SESSION['username']) ?>.</p>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="admin.php">Panel de administración</a>
    <?php endif; ?>

    <a href="productos.php">Ver productos</a> |
    <a href="logout.php">Cerrar sesión</a>
<?php endif; ?>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>
