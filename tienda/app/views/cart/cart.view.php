<?php include __DIR__ . '/../layout/header.php'; ?>

<h2>Carrito de compras</h2>

<?php if (empty($carrito)): ?>
    <p>El carrito está vacío.</p>
<?php else: ?>

<table border="1" cellpadding="8">
    <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Total</th>
        <th>Acciones</th>
    </tr>

    <?php $total = 0; ?>

    <?php foreach ($carrito as $item): ?>
        <?php $subtotal = $item['producto']->precio * $item['cantidad']; ?>
        <?php $total += $subtotal; ?>

        <tr>
            <td><?= htmlspecialchars($item['producto']->nombre) ?></td>
            <td><?= number_format($item['producto']->precio, 2) ?> €</td>
            <td><?= $item['cantidad'] ?></td>
            <td><?= number_format($subtotal, 2) ?> €</td>
            <td>
                <a href="/tienda/public/eliminar_carrito.php?id=<?= $item['producto']->id ?>">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<h3>Total: <?= number_format($total, 2) ?> €</h3>

<a href="/tienda/public/checkout.php">Confirmar compra</a>

<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
