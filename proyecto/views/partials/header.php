<!-- views/partials/header.php -->
<?php
require_once __DIR__ . '/../../config/config.php';

// Iniciar la sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión de Documentos</title>
    <link rel="stylesheet" href="<?= BASE_URL; ?>public/css/styles.css">
    <!-- Bootstrap CSS -->
    <!-- Asegúrate de utilizar la versión correcta de Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <!-- Marca o logo -->
            <a class="navbar-brand" href="<?= BASE_URL; ?>">SGD</a>
            <!-- Botón para colapsar el menú en dispositivos móviles -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Enlaces del menú -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- ml-auto para alinear los elementos a la derecha -->
                <ul class="navbar-nav ml-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Enlaces según el rol del usuario -->
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL; ?>index.php?action=teacherDashboard">Panel del Docente</a>
                            </li>
                        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'student'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL; ?>index.php?action=studentDashboard">Panel del Estudiante</a>
                            </li>
                        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL; ?>index.php?action=adminDashboard">Panel de Administración</a>
                            </li>
                        <?php endif; ?>
                        <!-- Nombre de usuario y opción de cerrar sesión -->
                        <li class="nav-item">
                            <a class="nav-link" href="#"><?= $_SESSION['username']; ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL; ?>index.php?action=logout">Cerrar Sesión</a>
                        </li>
                    <?php else: ?>
                        <!-- Enlace de iniciar sesión para usuarios no autenticados -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL; ?>index.php?action=login">Iniciar Sesión</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
