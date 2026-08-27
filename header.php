<?php

if (!isset($activeTab)) { $activeTab = 'estreno'; }
$tituloProyecto = "QHATI QHATI: EL VUELO NOCTURNO DE INTI";
$subtitulo      = "Del mito ancestral andino a la preservación del autocuidado mediante tecnología digital";
$mencion        = "Desarrollo de Software";
$estudiante     = "Helen Yvette Canqui Phuña ";
?>
<!DOCTYPE html>
<html lang="es"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloProyecto ?> - Estreno Cinemático</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para Íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bs-body-bg: #090a0f;
            --bs-body-color: #d1d5db;
            --primary-accent: #e50914; /* Rojo Cine / Estreno */
            --secondary-accent: #66fcf1; /* Cían Software / Tech */
            --gold-accent: #f5a623; /* Dorado Místico / Sol Andino */
            --card-bg: #141824;
            --border-color: #262e42;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, .nav-link {
            font-family: 'Montserrat', sans-serif;
        }

        .hero-header {
            background: linear-gradient(180deg, rgba(9,10,15,0.6) 0%, rgba(9,10,15,1) 100%), 
                        url('https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=1200') center/cover no-repeat;
            padding: 90px 0 50px 0;
            border-bottom: 3px solid var(--primary-accent);
        }

        .badge-mencion {
            background-color: var(--primary-accent);
            color: #fff;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
        }

        .nav-tabs {
            border-bottom: 2px solid var(--border-color);
        }
        .nav-tabs .nav-link {
            color: #9ca3af;
            border: none;
            font-weight: 700;
            padding: 14px 20px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .nav-tabs .nav-link:hover {
            color: var(--secondary-accent);
            background-color: rgba(255,255,255,0.02);
        }
        .nav-tabs .nav-link.active {
            color: #ffffff;
            background-color: var(--primary-accent);
            border: none;
            border-radius: 6px 6px 0 0;
            box-shadow: 0 -4px 10px rgba(229, 9, 20, 0.3);
        }

        .custom-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.6);
        }

        .timeline-step {
            border-left: 3px solid var(--gold-accent);
            padding-left: 15px;
            margin-bottom: 20px;
        }

        .mockup-img {
            border: 2px solid var(--secondary-accent);
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .mockup-img:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 252, 241, 0.3);
        }
    </style>
</head>
<body>

    
    <header class="hero-header text-center text-white mb-4">
        <div class="container">
            
            <h1 class="display-3 fw-bold text-uppercase text-danger mb-2"><?= $tituloProyecto ?></h1>
            <p class="lead text-light max-w-75 mx-auto mb-3"><?= $subtitulo ?></p>
            <p class="text-muted small">Desarrollado por: <strong><?= $estudiante ?></strong> | Taller de Proyectos - Carrera de Informática</p>
        </div>
    </header>

    
    <main class="container mb-5 flex-grow-1">
        <ul class="nav nav-tabs nav-fill mb-4" id="cineTabs">
            <li class="nav-item">
                <a class="nav-link <?= ($activeTab == 'estreno') ? 'active' : '' ?>" href="index.php"><i class="fa-solid fa-film me-2"></i>El Estreno</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($activeTab == 'relato') ? 'active' : '' ?>" href="relato.php"><i class="fa-solid fa-book-open me-2"></i>Relato & Adaptación</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($activeTab == 'heroe') ? 'active' : '' ?>" href="heroe.php"><i class="fa-solid fa-mask me-2"></i>Camino del Héroe</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($activeTab == 'storyboard') ? 'active' : '' ?>" href="storyboard.php"><i class="fa-solid fa-images me-2"></i>Guion & Storyboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($activeTab == 'software') ? 'active' : '' ?>" href="software.php"><i class="fa-solid fa-mobile-screen me-2"></i>Propuesta Software</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($activeTab == 'ia') ? 'active' : '' ?>" href="ia.php"><i class="fa-solid fa-robot me-2"></i>Evidencia IA</a>
            </li>
        </ul>





       