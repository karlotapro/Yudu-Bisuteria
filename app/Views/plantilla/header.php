<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YuDu Bisutería Artesanal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --rosa-vivo: #ff6b8b;
            --rosa-hover: #ff4770;
            --verde-fresco: #2ec4b6;
            --verde-hover: #1b9aaa;
            --amarillo-brillante: #ffbf00;
            --amarillo-suave: #fff9bf;
            --fondo-alegre: #fff9fb;
            --texto-oscuro: #2b2d42;
            --blanco: #ffffff;
        }

        body {
            background-color: var(--fondo-alegre);
            color: var(--texto-oscuro);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: 'Fredoka', sans-serif;
        }

        /* Navbar Unificada */
        .navbar-custom {
            background: linear-gradient(135deg, #ffffff 0%, #fff0f5 100%);
            border-bottom: 4px solid var(--rosa-vivo);
            box-shadow: 0 4px 15px rgba(255, 107, 139, 0.15);
        }

        /* Tarjetas de Contenido */
        .card-custom {
            border: 3px solid #ffe3ec;
            border-radius: 22px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            background: var(--blanco);
            overflow: hidden;
        }

        .card-producto {
            border: 3px solid #ffe3ec;
            border-radius: 22px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            background: var(--blanco);
            overflow: hidden;
        }

        .card-producto:hover {
            transform: translateY(-6px);
            border-color: var(--rosa-vivo);
            box-shadow: 0 12px 25px rgba(255, 107, 139, 0.25);
        }

        .img-container {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 16px;
            background-color: #f7f7f7;
        }

        /* Botones */
        .btn-rosa {
            background-color: var(--rosa-vivo);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            padding: 0.6rem 1.4rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.3);
        }

        .btn-rosa:hover {
            background-color: var(--rosa-hover);
            color: white;
            transform: scale(1.03);
        }

        .btn-verde {
            background-color: var(--verde-fresco);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            padding: 0.6rem 1.4rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(46, 196, 182, 0.3);
        }

        .btn-verde:hover {
            background-color: var(--verde-hover);
            color: white;
            transform: scale(1.03);
        }

        .btn-amarillo {
            background-color: var(--amarillo-brillante);
            color: #4a3b00;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            padding: 0.5rem 1.2rem;
            transition: all 0.3s ease;
        }

        .btn-amarillo:hover {
            background-color: #e6ac00;
            color: #2b2000;
        }

        .badge-categoria {
            background-color: var(--amarillo-brillante) !important;
            color: #4a3b00 !important;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 0.4em 0.9em;
            border-radius: 30px;
        }

        .badge-precio {
            background-color: #e8fcc2;
            color: #2b6100;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
        }
    </style>
</head>
<body>
<?php if (session()->get('logged_in')): ?>
<nav class="navbar navbar-expand-lg navbar-custom py-3 mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold fs-3 text-dark d-flex align-items-center" href="<?= session()->get('id_rol') == 1 ? base_url('productos') : base_url('catalogo') ?>">
        <span class="me-2" style="color: var(--rosa-vivo);">💎</span> YuDu <span style="color: var(--verde-fresco);" class="ms-1">Bisutería</span>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Enlaces de navegación según el rol -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
        <?php if(session()->get('id_rol') == 1): ?>
          <li class="nav-item">
            <a class="nav-link fw-bold text-dark" href="<?= base_url('productos') ?>"><i class="fas fa-boxes me-1"></i> Inventario</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-bold text-dark" href="<?= base_url('categorias') ?>"><i class="fas fa-tags me-1"></i> Categorías</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link fw-bold text-dark" href="<?= base_url('catalogo') ?>"><i class="fas fa-store me-1"></i> Catálogo</a>
          </li>
        <?php endif; ?>
      </ul>

      <!-- Sección derecha de la barra -->
      <div class="d-flex align-items-center gap-3">
        <?php if(session()->get('id_rol') == 1): ?>
            <span class="badge bg-danger rounded-pill px-3 py-2 fs-6"><i class="fas fa-user-shield me-1"></i> Administrador</span>
        <?php else: ?>
            <span class="fw-bold text-dark"><i class="fas fa-smile me-1" style="color: var(--amarillo-brillante);"></i> ¡Hola, <?= session()->get('nombre') ?>!</span>
            
            <!-- BOTÓN DEL CARRITO CON CONTADOR -->
            <?php 
                $carrito = session()->get('carrito') ?? [];
                $cantidadTotal = 0;
                foreach($carrito as $item) {
                    $cantidadTotal += $item['cantidad'];
                }
            ?>
            <a href="<?= base_url('carrito') ?>" class="btn btn-verde rounded-pill position-relative px-3 py-2">
                <i class="fas fa-shopping-cart me-1"></i> Carrito
                <?php if($cantidadTotal > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= $cantidadTotal ?>
                    </span>
                <?php endif; ?>
            </a>
        <?php endif; ?>

        <a href="<?= base_url('login/salir') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold ms-2">
          <i class="fas fa-sign-out-alt me-1"></i>Salir
        </a>
      </div>
    </div>
  </div>
</nav>
<?php endif; ?>