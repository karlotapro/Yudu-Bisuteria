<?= view('plantilla/header') ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-custom p-4">
                <h3 class="text-center mb-4 fw-bold"><i class="fas fa-plus-circle me-2" style="color: var(--dorado);"></i>Agregar Nuevo Producto</h3>
                <form method="post" action="<?= base_url('productos/guardar') ?>" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label fw-bold">Foto del Producto (Pulsera / Collar)</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-verde">Guardar Producto</button>
</form>
                <form action="<?= base_url('productos/guardar') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Accesorio</label>
                        <input type="text" name="nombre" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Categoría</label>
                        <select name="idCategoria" class="form-select" required>
                            <option value="">-- Seleccione una categoría --</option>
                            <?php foreach($categorias as $c): ?>
                                <option value="<?= $c['idCategoria'] ?>"><?= $c['nombreCategoria'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Precio (Q.)</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required placeholder="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Stock Inicial</label>
                            <input type="number" name="stock" class="form-control" required placeholder="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" placeholder="Detalles de materiales, colores, etc."></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-bisuteria fw-bold py-2">Guardar Producto</button>
                        <a href="<?= base_url('productos') ?>" class="btn btn-light text-muted">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= view('plantilla/footer') ?>