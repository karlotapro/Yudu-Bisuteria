<div class="container my-5">
    <div class="card shadow-sm border-0 p-4 mx-auto" style="max-width: 700px;">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #2ec4b6;">🎉 ¡Gracias por tu compra!</h2>
            <p class="text-muted">Orden #<?= $venta['id_venta'] ?> - Confirmación de Pedido</p>
        </div>

        <!-- DATOS DEL CLIENTE -->
        <div class="p-3 mb-4 rounded" style="background-color: #f8f9fa;">
            <h5 class="fw-bold mb-3" style="color: #ff6b8b;">📋 Datos del Cliente</h5>
            <p class="m-1"><strong>Nombre:</strong> <?= $cliente['nombre'] ?></p>
            <p class="m-1"><strong>Correo:</strong> <?= $cliente['correo'] ?></p>
            <p class="m-1"><strong>Teléfono:</strong> <?= $cliente['telefono'] ?? 'No especificado' ?></p>
            <p class="m-1"><strong>Dirección de Entrega:</strong> <?= $cliente['direccion'] ?? 'No especificada' ?></p>
            <p class="m-1"><strong>Fecha de Orden:</strong> <?= $venta['fecha'] ?></p>
        </div>

        <!-- RESUMEN DE PRODUCTOS -->
        <h5 class="fw-bold mb-3" style="color: #ff6b8b;">🛍️ Productos Comprados</h5>
        <ul class="list-group mb-4">
            <?php foreach ($detalles as $d): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold"><?= $d['nombre'] ?></span>
                        <br><small class="text-muted">Cantidad: <?= $d['cantidad'] ?> x Q. <?= number_format($d['precio_unitario'], 2) ?></small>
                    </div>
                    <span class="fw-bold">Q. <?= number_format($d['subtotal'], 2) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="d-flex justify-content-between align-items-center border-top pt-3">
            <h4 class="fw-bold">Total Pagado:</h4>
            <h4 class="fw-bold" style="color: #2ec4b6;">Q. <?= number_format($venta['total'], 2) ?></h4>
        </div>

        <div class="text-center mt-4">
            <a href="<?= base_url('catalogo') ?>" class="btn text-white fw-bold px-4" style="background-color: #ff6b8b;">Volver al Catálogo</a>
        </div>
    </div>
</div>