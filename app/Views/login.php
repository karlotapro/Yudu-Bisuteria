<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YuDu Bisutería Artesanal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --rosa-vivo: #ff6b8b;
            --rosa-hover: #ff4770;
            --verde-fresco: #2ec4b6;
            --verde-hover: #1b9aaa;
            --amarillo-brillante: #ffbf00;
            --fondo-alegre: #fff9fb;
            --texto-oscuro: #2b2d42;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--fondo-alegre);
            color: var(--texto-oscuro);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        /* Lado Izquierdo: Presentación Fija */
        .hero-section {
            background: linear-gradient(135deg, #ff6b8b 0%, #2ec4b6 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            position: relative;
        }

        .hero-title {
            font-family: 'Fredoka', sans-serif;
            font-size: 3.8rem;
            color: white;
            line-height: 1.1;
            text-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Tarjetas estáticas (sin animaciones ni movimiento) */
        .badge-static {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 1rem 1.5rem;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            font-weight: 700;
        }

        /* Lado Derecho: Formulario Fijo */
        .login-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
        }

        .brand-logo {
            font-family: 'Fredoka', sans-serif;
            font-size: 2.8rem;
            color: var(--texto-oscuro);
        }

        /* Campos estilo Píldora */
        .input-pill {
            background: #ffffff;
            border: 3px solid #ffe3ec;
            border-radius: 50px;
            padding: 0.9rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .input-pill:focus {
            border-color: var(--verde-fresco);
            box-shadow: 0 0 0 0.25rem rgba(46, 196, 182, 0.2);
            outline: none;
            background: #ffffff;
        }

        /* Botones sin animaciones excesivas */
        .btn-rosa-pill {
            background-color: var(--rosa-vivo);
            color: white;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            padding: 1rem 2rem;
            box-shadow: 0 8px 20px rgba(255, 107, 139, 0.35);
        }

        .btn-rosa-pill:hover {
            background-color: var(--rosa-hover);
            color: white;
        }

        .btn-amarillo-pill {
            background-color: var(--amarillo-brillante);
            color: #4a3b00;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            padding: 0.8rem 1.8rem;
            box-shadow: 0 6px 18px rgba(255, 191, 0, 0.35);
        }

        .btn-amarillo-pill:hover {
            background-color: #e6ac00;
            color: #2b2000;
        }

        @media (max-width: 991px) {
            .hero-section { min-height: auto; padding: 3rem 2rem; }
            .hero-title { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

<div class="row g-0 min-vh-100">
    
    <div class="col-lg-6 hero-section">
        <div>
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-bold mb-3 shadow-sm">
                Bisutería hecha a mano y hecha con amor
            </span>
            <h1 class="hero-title mb-4">
                Expresa tu estilo con detalles únicos
            </h1>
            <p class="text-white fs-5 opacity-90 mb-5">
                Pulseras, collares y accesorios llenos de color diseñados para brillar contigo.
            </p>

            <div class="d-flex flex-wrap gap-3">
                <div class="badge-static">
                   
                    <div>
                        <div class="small text-muted">Colección</div>
                        <div>Collares Únicos</div>
                    </div>
                </div>
                <div class="badge-static">
                    
                    <div>
                        <div class="small text-muted">Diseños</div>
                        <div>100% Artesanales</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 login-section">
        <div class="login-wrapper">
            
            <div class="mb-5">
                <h2 class="brand-logo mb-1">
                    YuDu <span style="color: var(--verde-fresco);">Bisutería</span>
                </h2>
                <p class="text-muted fw-medium">La mera mera de toda Guate</p>
            </div>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert rounded-4 border-0 p-3 mb-4 fw-bold text-center" style="background-color: #ffe3ec; color: var(--rosa-hover);">
                    <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login/autenticar') ?>" method="post">
                
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark ms-2">Correo Electrónico</label>
                    <input type="email" name="correo" class="form-control input-pill" >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark ms-2">Contraseña</label>
                    <input type="password" name="password" class="form-control input-pill" >
                </div>

                <div class="d-grid gap-3 pt-2">
                    <button type="submit" class="btn btn-rosa-pill">
                        Iniciar Sesión <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>

            </form>

            <div class="mt-5 pt-4 border-top text-center">
                <p class="text-muted fw-medium mb-3">¿Aún no eres parte de nuestra increible YuduFamily?</p>
                <a href="<?= base_url('login/registro') ?>" class="btn btn-amarillo-pill text-decoration-none d-inline-block">
                    <i class="fas fa-sparkles me-2"></i>Se parte entonces
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>