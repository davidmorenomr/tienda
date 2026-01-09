<?php include __DIR__ . '/../layout/header.php'; ?>

<h2>Editar usuario</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="/tienda/public/usuario_editar.php">
    <input type="hidden" name="id" value="<?= $usuario->id ?>">

    <label>Usuario:</label><br>
    <input type="text" name="username" value="<?= htmlspecialchars($usuario->username) ?>" required><br><br>

    <label>Nueva contraseña (opcional):</label><br>
    <input type="password" name="password"><br><br>

    <label>Rol:</label><br>
    <select name="role">
        <option value="cliente" <?= $usuario->role === 'cliente' ? 'selected' : '' ?>>Cliente</option>
        <option value="admin" <?= $usuario->role === 'admin' ? 'selected' : '' ?>>Administrador</option>
    </select><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<br>
<a href="/tienda/public/usuarios.php">Volver</a>

<?php include __DIR__ . '/../layout/footer.php'; ?>
