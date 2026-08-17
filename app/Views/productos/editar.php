<?= view('plantilla/header') ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom p-4 p-sm-5">
                
                <div class="mb-4 text-center">
                    <h3 class="fw-bold" style="color: var(--rosa-vivo);">Editar Producto</h3>
                    <p class="text-muted">Modifica la información o actualiza la foto</p>
                </div>

                <form method="post" action="<?= base_url('productos/actualizar') ?>" enctype="multipart/form-data">
                    <input type="hidden" name="idProducto" value="<?= $producto['idProducto'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Producto</label>
                        <input type="text" name="nombre" class="form-control rounded-4 py-2" value="<?= $producto['nombre'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea name="descripcion" class="form-control rounded-4" rows="2"><?= $producto['descripcion'] ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Precio (Q.)</label>
                            <input type="number" step="0.01" name="precio" class="form-control rounded-4 py-2" value="<?= $producto['precio'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Cantidad / Stock</label>
                            <input type="number" name="stock" class="form-control rounded-4 py-2" value="<?= $producto['stock'] ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Categoría</label>
                        <select name="idCategoria" class="form-select rounded-4 py-2" required>
                            <?php foreach($categorias as $c): ?>
                                <option value="<?= $c['idCategoria'] ?>" <?= $c['idCategoria'] == $producto['idCategoria'] ? 'selected' : '' ?>>
                                    <?= $c['nombreCategoria'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (session()->get('id_rol') == 1): ?>
                    <div class="mb-4 p-3 rounded-4" style="background-color: var(--amarillo-suave); border: 2px dashed var(--amarillo-brillante);">
                        <label class="form-label fw-bold text-dark"><i class="fas fa-camera me-1"></i> Imagen del Producto (Exclusivo Administrador)</label>
                        <?php if(!empty($producto['imagen']) && file_exists('uploads/' . $producto['imagen'])): ?>
                            <div class="mb-2 d-flex align-items-center">
                                <span class="text-muted me-2 small">Foto actual:</span>
                                <img src="<?= base_url('uploads/' . $producto['imagen']) ?>" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="imagen" class="form-control rounded-4 py-2 bg-white" accept="image/*">
                        <small class="text-muted">Sube un archivo solo si deseas reemplazar la imagen actual.</small>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-verde w-100 py-2 fw-bold">Actualizar Producto</button>
                        <a href="<?= base_url('productos') ?>" class="btn btn-light rounded-pill border w-100 py-2 fw-bold">Cancelar</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?= view('plantilla/footer') ?>