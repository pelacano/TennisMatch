<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/api.js"></script>
</head>
<body>
    <nav class="navbar <?php echo ($_SERVER['REQUEST_URI'] == '/' || $_SERVER['REQUEST_URI'] == '/home') ? 'navbar-transparent' : ''; ?>">
        <a href="/" class="navbar-brand">TennisMatch</a>
        
        <button class="navbar-toggler" id="menu-toggle" aria-label="Abrir menú">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <ul class="navbar-nav" id="navbar-nav">
            <li><a href="/matches">Partidos</a></li>
            <li><a href="/tournaments">Torneos</a></li>
            <li><a href="/activity">Actividad</a></li>
            <li><a href="/ranking">Ranking</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <li><a href="/admin" class="text-primary font-weight-bold">Admin</a></li>
                <?php endif; ?>
                <li><a href="/results">Resultados</a></li>
                <li><a href="/profile">Mi Cuenta</a></li>
                <li><a href="#" id="logout-btn">Cerrar Sesión</a></li>
            <?php else: ?>
                <li><a href="/login">Entrar</a></li>
                <li><a href="/register">Registro</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container">
        <div id="global-alert-container"></div>
