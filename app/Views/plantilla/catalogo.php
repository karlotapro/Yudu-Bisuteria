<?= view('plantilla/header') ?>

<div class="container py-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">✨ Nuestra Colección</h2>
        <p class="text-muted">Explora nuestros accesorios hechos a mano</p>
    </div>

    <div class="row g-4">
        <?php if(!empty($productos)): ?>
            <?php foreach($productos as $p): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card card-producto h-100 p-3 text-center shadow-sm border-0" style="border-radius: 20px; background: white;">
                    
                    <!-- IMAGEN O EMOJI -->
                    <div class="py-2 rounded-4 mb-3 d-flex align-items-center justify-content-center" style="background-color: #fbebe8; height: 180px;">
                        <?php if(!empty($p['imagen'])): ?>
                            <img src="<?= base_url('uploads/' . $p['imagen']) ?>" alt="<?= $p['nombre'] ?>" class="img-fluid rounded-3" style="max-height: 160px; object-fit: contain;">
                        <?php else: ?>
                            <span style="font-size: 3rem;">💎</span>
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-0 d-flex flex-column">
                        <span class="badge bg-light text-dark border align-self-center mb-2"><?= $p['nombreCategoria'] ?></span>
                        <h5 class="fw-bold mb-1"><?= $p['nombre'] ?></h5>
                        <p class="text-muted small mb-3"><?= $p['descripcion'] ?></p>
                        
                        <div class="mt-auto">
                            <h4 class="fw-bold text-dark mb-3">Q. <?= number_format($p['precio'], 2) ?></h4>
                            
                            <!-- BOTÓN CONECTADO AL CARRITO -->
                            <?php if($p['stock'] > 0): ?>
                                <a href="<?= base_url('carrito/agregar/' . $p['idProducto']) ?>" class="btn btn-bisuteria w-100 fw-bold" style="background-color: #ff6b8b; color: white;">
                                    <i class="fas fa-shopping-bag me-2"></i>Agregar
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 rounded-3" disabled>Agotado</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No hay productos agregados en la base de datos.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('plantilla/footer') ?>