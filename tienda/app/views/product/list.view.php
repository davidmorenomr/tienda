<?php include __DIR__ . '/../layout/header.php'; ?>

<h2>Gestión de productos</h2>

<a href="/tienda/public/producto_crear.php">Crear producto</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Descripción</th>
        <th>Imagen</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= $p->id ?></td>
            <td><?= htmlspecialchars($p->nombre) ?></td>
            <td><?= number_format($p->precio, 2) ?> €</td>
            <td><?= htmlspecialchars($p->descripcion) ?></td>
            <td><img src="<?= htmlspecialchars($p->imagen) ?>" width="60"></td>
            <td>
                <a href="/tienda/public/producto_editar.php?id=<?= $p->id ?>">Editar</a> |
                <a href="/tienda/public/producto_eliminar.php?id=<?= $p->id ?>"
                   onclick="return confirm('¿Eliminar producto?')">
                   Eliminar
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
