<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Zapatillas</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        nav a { margin-right: 15px; }
    </style>
</head>
<body>

<nav>
    <a href="/tienda/public/index.php">Inicio</a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/tienda/public/carrito.php">Carrito</a>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="/tienda/public/usuarios.php">Usuarios</a>
            <a href="/tienda/public/productos_admin.php">Productos</a>
        <?php endif; ?>

        <a href="/tienda/public/logout.php">Cerrar sesión</a>
    <?php else: ?>
        <a href="/tienda/public/login.php">Iniciar sesión</a>
        <a href="/tienda/public/register.php">Registrarse</a>
    <?php endif; ?>
</nav>

<hr>
