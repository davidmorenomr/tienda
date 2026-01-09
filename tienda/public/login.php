<?php
session_start();
require_once __DIR__ . '/../app/models/User.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = User::findByUsername($username);

    // 🔍 Diagnóstico: mostrar datos antes de verificar
    

    if ($user && password_verify($password, $user->password)) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['role'] = $user->role;

        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>

<?php include __DIR__ . '/../app/views/layout/header.php'; ?>

<h2>Iniciar sesión</h2>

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

    <button type="submit">Entrar</button>
</form>

<?php include __DIR__ . '/../app/views/layout/footer.php'; ?>

