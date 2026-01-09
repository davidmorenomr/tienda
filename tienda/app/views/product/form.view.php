<?php include __DIR__ . '/../layout/header.php'; ?>

<h2><?= isset($producto) ? 'Editar producto' : 'Crear producto' ?></h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="">
    <?php if (isset($producto)): ?>
        <input type="hidden" name="id" value="<?= $producto->id ?>">
    <?php endif; ?>

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?= $producto->nombre ?? '' ?>" required><br><br>

    <label>Precio (€):</label><br>
    <input type="number" step="0.01" name="precio" value="<?= $producto->precio ?? '' ?>" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion" required><?= $producto->descripcion ?? '' ?></textarea><br><br>

    <label>URL de imagen:</label><br>
    <input type="text" name="imagen" value="<?= $producto->imagen ?? '' ?>"><br><br>

    <button type="submit"><?= isset($producto) ? 'Guardar cambios' : 'Crear producto' ?></button>
</form>

<br>
<a href="/tienda/public/productos_admin.php">Volver</a>

<?php include __DIR__ . '/../layout/footer.php'; ?>
