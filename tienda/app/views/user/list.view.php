<?php include __DIR__ . '/../layout/header.php'; ?>

<h2>Gestión de usuarios</h2>

<a href="/tienda/public/usuario_crear.php">Crear nuevo usuario</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= $u->id ?></td>
            <td><?= htmlspecialchars($u->username) ?></td>
            <td><?= htmlspecialchars($u->role) ?></td>
            <td>
                <a href="/tienda/public/usuario_editar.php?id=<?= $u->id ?>">Editar</a> |
                <a href="/tienda/public/usuario_eliminar.php?id=<?= $u->id ?>"
                   onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                   Eliminar
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
