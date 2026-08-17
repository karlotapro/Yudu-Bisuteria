<?= view('plantilla/header') ?>

<div class="container d-flex align-items-center justify-content-center py-5" style="min-height: 90vh;">
    <div class="row w-100 justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card card-auth">
                <div class="row g-0">
                    
                    <div class="col-md-5 auth-banner d-none d-md-flex">
                        <div class="auth-banner-content">
                            <div class="mb-3" style="font-size: 3.5rem;">💎</div>
                            <h3 class="fw-bold mb-2">Únete a Nosotros</h3>
                            <p class="small text-white-50">Crea tu cuenta para realizar pedidos y explorar nuestros catálogo exclusivo.</p>
                        </div>
                    </div>

                    <div class="col-md-7 p-4 p-sm-5 bg-white">
                        <div class="mb-4 text-center text-md-start">
                            <h3 class="fw-bold text-dark mb-1">Crear Cuenta</h3>
                            <p class="text-muted small">Completa tus datos para registrarte en la plataforma.</p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger border-0 rounded-3 py-2 small text-center mb-4">
                                <i class="fas fa-exclamation-circle me-1"></i> <?= session()->getFlashdata('error') ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= base_url('login/registrarCliente') ?>">
                            
                            <div class="mb-3">
                                <label class="form-label-custom">Nombre Completo</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="nombre" class="form-control" required placeholder="Tu nombre y apellido">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Correo Electrónico</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" name="correo" class="form-control" required placeholder="correo@ejemplo.com">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">Teléfono</label>
                                    <div class="input-group-custom">
                                        <i class="fas fa-phone"></i>
                                        <input type="text" name="telefono" class="form-control" placeholder="12345678">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label-custom">Contraseña</label>
                                    <div class="input-group-custom">
                                        <i class="fas fa-lock"></i>
                                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Dirección de Entrega</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input type="text" name="direccion" class="form-control" placeholder="Tu dirección de entrega">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-bisuteria w-100 mt-2 mb-3">Registrarme</button>

                            <div class="text-center">
                                <p class="text-muted small mb-0">¿Ya tienes una cuenta? 
                                    <a href="<?= base_url('/') ?>" class="link-custom">Inicia sesión aquí</a>
                                </p>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?= view('plantilla/footer') ?>