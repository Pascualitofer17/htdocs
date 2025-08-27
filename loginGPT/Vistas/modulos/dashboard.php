<?php
// Verificar si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está logueado
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body>

<!-- Incluir el menú -->
<?php include 'menu.php'; ?>

<!-- Contenido del dashboard -->
<div class="container mt-5">
    <h1>
        Bienvenido 
        <?php 
        echo $_SESSION['username']; 
        ?> 
        al Dashboard
    </h1>
    <p>Has iniciado sesión correctamente.</p>

    <!-- Aquí puedes añadir más secciones del dashboard -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Perfil de Usuario</h5>
                    <p class="card-text">Visualiza y edita la información de tu perfil.</p>
                    <a href="#" class="btn btn-primary">Ir al perfil</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Configuraciones</h5>
                    <p class="card-text">Administra las configuraciones de tu cuenta.</p>
                    <a href="#" class="btn btn-primary">Ir a configuraciones</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Soporte</h5>
                    <p class="card-text">Obtén ayuda y soporte técnico.</p>
                    <a href="#" class="btn btn-primary">Obtener soporte</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS y SweetAlert2 desde CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
