<?php include __DIR__ . '/../layout/header.php'; ?>

<h2>Crear usuario</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="/tienda/public/usuario_crear.php">
    <label>Usuario:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Rol:</label><br>
    <select name="role">
        <option value="cliente">Cliente</option>
        <option value="admin">Administrador</option>
    </select><br><br>

    <button type="submit">Crear usuario</button>
</form>

<br>
<a href="/tienda/public/usuarios.php">Volver</a>

<?php include __DIR__ . '/../layout/footer.php'; ?>
