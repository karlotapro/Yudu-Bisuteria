<?= view('plantilla/header') ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-gem me-2" style="color: var(--dorado);"></i>Inventario de Bisutería</h2>
        <a href="<?= base_url('productos/crear') ?>" class="btn btn-bisuteria px-3 fw-bold">+ Nuevo Producto</a>
    </div>

    <div class="card card-custom p-3 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($productos as $p): ?>
                    <tr>
                        <td><?= $p['idProducto'] ?></td>
                        <td class="text-start">
                            <strong><?= $p['nombre'] ?></strong><br>
                            <small class="text-muted"><?= $p['descripcion'] ?></small>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= $p['nombreCategoria'] ?></span></td>
                        <td>Q. <?= number_format($p['precio'], 2) ?></td>
                        <td>
                            <?php if($p['stock'] <= 5): ?>
                                <span class="badge bg-danger"><?= $p['stock'] ?> (Agotándose)</span>
                            <?php else: ?>
                                <span class="badge bg-success"><?= $p['stock'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('productos/editar/'.$p['idProducto']) ?>" class="btn btn-warning btn-sm rounded-circle"><i class="fas fa-edit"></i></a>
                            <a href="<?= base_url('productos/eliminar/'.$p['idProducto']) ?>" class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('¿Deseas eliminar este accesorio?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('plantilla/footer') ?>