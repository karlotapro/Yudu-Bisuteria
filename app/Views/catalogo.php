<?= view('plantilla/header') ?>

<div class="container py-4">
    <div class="text-center mb-5 p-4 rounded-5" style="background: linear-gradient(135deg, #ffe3ec 0%, #e6fffa 50%, #fff9db 100%); border: 3px dashed var(--rosa-vivo);">
        <h1 class="fw-bold display-5" style="color: var(--rosa-vivo);">Colección de YuduBisutería</h1>
        <p class="fs-5 fw-medium text-secondary mb-0">Encuentra tus collares, pulseras y accesorios favoritos hechos a mano</p>
    </div>

    <div class="row g-4">
        <?php if(!empty($productos)): ?>
            <?php foreach($productos as $p): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card card-producto h-100 p-3 text-center">
                    
                    <div class="position-relative mb-3">
                        <?php if(!empty($p['imagen']) && file_exists('uploads/' . $p['imagen'])): ?>
                            <img src="<?= base_url('uploads/' . $p['imagen']) ?>" class="img-container" alt="<?= $p['nombre'] ?>">
                        <?php else: ?>
                            <div class="img-container d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #ffd6e0 0%, #cefad0 100%); font-size: 4rem;">
                                📿
                            </div>
                        <?php endif; ?>
                        
                        <span class="badge badge-categoria position-absolute top-0 start-0 m-2 shadow-sm">
                            <?= $p['nombreCategoria'] ?>
                        </span>
                    </div>

                    <div class="card-body p-0 d-flex flex-column">
                        <h4 class="fw-bold text-dark mb-1"><?= $p['nombre'] ?></h4>
                        <p class="text-muted small mb-3"><?= $p['descripcion'] ?></p>
                        
                        <div class="mt-auto">
                            <div class="mb-3">
                                <span class="badge-precio">Q. <?= number_format($p['precio'], 2) ?></span>
                            </div>

                            <!-- BOTÓN CONECTADO AL CARRITO -->
                            <?php if($p['stock'] > 0): ?>
                                <a href="<?= base_url('carrito/agregar/' . $p['idProducto']) ?>" class="btn btn-rosa w-100 fw-bold">
                                    <i class="fas fa-shopping-cart me-2"></i>Añadir al Carrito
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 rounded-pill fw-bold" disabled>Agotado 😔</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="p-5 rounded-4" style="background-color: var(--amarillo-suave);">
                    <h3 class="fw-bold text-warning">¡Ups! Aún no hay productos subidos</h3>
                    <p class="text-muted">Nuestros administradores agregarán nuevos collares y pulseras muy pronto.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('plantilla/footer') ?>