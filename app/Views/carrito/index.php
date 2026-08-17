<div class="container my-5">
    <h2 class="fw-bold mb-4" style="color: #ff6b8b;">🛒 Tu Carrito de Compras</h2>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info text-center">
            Tu carrito está vacío. <a href="<?= base_url('catalogo') ?>" class="fw-bold">Ir al catálogo a comprar</a>.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td>
                                <img src="<?= base_url('uploads/' . $item['imagen']) ?>" width="50" class="rounded me-2">
                                <?= $item['nombre'] ?>
                            </td>
                            <td>Q. <?= number_format($item['precio'], 2) ?></td>
                            <td><?= $item['cantidad'] ?></td>
                            <td>Q. <?= number_format($item['subtotal'], 2) ?></td>
                            <td>
                                <a href="<?= base_url('carrito/eliminar/' . $item['id']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 p-3 bg-light rounded">
            <h4 class="m-0 fw-bold">Total: <span style="color: #2ec4b6;">Q. <?= number_format($total, 2) ?></span></h4>
            <div>
                <a href="<?= base_url('catalogo') ?>" class="btn btn-outline-secondary me-2">Seguir Comprando</a>
                <a href="<?= base_url('carrito/finalizar') ?>" class="btn text-white fw-bold" style="background-color: #ff6b8b;">Confirmar y Finalizar Compra</a>
            </div>
        </div>
    <?php endif; ?>
</div>