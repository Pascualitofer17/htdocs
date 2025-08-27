<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login MVC</title>
    <!-- Bootstrap y SweetAlert2 desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <?php
        // Verificar si se ha iniciado sesión o no
        session_start();
        if (isset($_SESSION["user_id"])) {
            // Si el usuario está autenticado, cargar el dashboard
            $dashboard = new ControladorDashboard();
            $dashboard->CargarDashboard();
        } else {
            // Si no está autenticado, cargar el formulario de login
            $login = new ControladorLogin();
            $login->CargarLogin();
        }
        ?>
    </div>

    <!-- Bootstrap JS y SweetAlert2 desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
