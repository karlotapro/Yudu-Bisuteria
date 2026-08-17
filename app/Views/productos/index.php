<?= view('plantilla/header') ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 p-4 rounded-5" style="background: linear-gradient(135deg, #ffe3ec 0%, #e6fffa 100%); border: 3px dashed var(--rosa-vivo);">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--rosa-vivo);">Administración Yudu</h2>
        
        </div>
        <a href="<?= base_url('productos/crear') ?>" class="btn btn-verde fw-bold">
            <i class="fas fa-plus-circle me-2"></i>Agregar Producto
        </a>
    </div>

    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: var(--rosa-vivo); color: white;">
                    <tr>
                        <th class="py-3 px-3">Imagen</th>
                        <th class="py-3">Producto</th>
                        <th class="py-3">Categoría</th>
                        <th class="py-3">Precio</th>
                        <th class="py-3">Stock</th>
                        <th class="py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($productos)): ?>
                        <?php foreach($productos as $p): ?>
                        <tr>
                            <td class="px-3" style="width: 90px;">
                                <?php if(!empty($p['imagen']) && file_exists('uploads/' . $p['imagen'])): ?>
                                    <img src="<?= base_url('uploads/' . $p['imagen']) ?>" class="rounded-4" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid var(--rosa-vivo);">
                                <?php else: ?>
                                    <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: var(--amarillo-suave); font-size: 1.5rem;">
                                        ✨
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= $p['nombre'] ?></strong><br>
                                <small class="text-muted"><?= $p['descripcion'] ?></small>
                            </td>
                            <td>
                                <span class="badge badge-categoria"><?= $p['nombreCategoria'] ?></span>
                            </td>
                            <td>
                                <span class="badge-precio">Q. <?= number_format($p['precio'], 2) ?></span>
                            </td>
                            <td>
                                <?php if($p['stock'] > 5): ?>
                                    <span class="badge bg-success rounded-pill px-3"><?= $p['stock'] ?> en stock</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark rounded-pill px-3"><?= $p['stock'] ?> poco stock</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('productos/editar/' . $p['idProducto']) ?>" class="btn btn-amarillo btn-sm me-1" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('productos/eliminar/' . $p['idProducto']) ?>" class="btn btn-danger btn-sm rounded-circle px-2" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No hay productos registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('plantilla/footer') ?>