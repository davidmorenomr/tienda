<?php
session_start();
require_once __DIR__ . '/../app/models/User.php';

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (User::findByUsername($username)) {
        $error = 'El usuario ya existe';
    } else {
        if (User::create($username, $password, 'cliente')) {
            $mensaje = 'Usuario registrado correctamente. Ya puedes iniciar sesión.';
        } else {
            $error = 'Error al registrar el usuario';
        }
    }
}
?>

<?php include __DIR__ . '/../app/views/layout/header.php'; ?>

<h2>Registro</h2>

<?php if ($mensaje): ?>
    <p style="color:green;"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Usuario:
        <input type="text" name="username" required>
    </label><br><br>

    <label>Contraseña:
        <input type="password" name="password" required>
    </label><br><br>

    <button type="submit">Registrarse</button>
</form>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>
