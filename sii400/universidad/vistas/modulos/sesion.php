<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Universidad - Iniciar Sesión</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        html, body { height: 100%; }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f4f6f9;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

<main class="login-box">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white text-center">
            <h1 class="h3 my-2"><b>Sistema</b> Universidad</h1>
        </div>
        <div class="card-body p-4">
            <p class="text-center text-muted mb-4">Ingresa tus credenciales</p>
            
            <form method="post">
                <div class="input-group mb-4">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="Usuario" name="ingUsuario" required autocomplete="username">
                </div>
                
                <div class="input-group mb-4">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" placeholder="Contraseña" name="ingPassword" required autocomplete="current-password">
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
                </div>
            </form>

            <?php
                // Este bloque PHP imprime el script con la alerta de error si el login falla.
                // Ahora, cuando se ejecute, la librería SweetAlert2 ya estará cargada.
                $login = new ControladorUsuarios();
                $login->ctrIngresoUsuario();
            ?>
        </div>
    </div>
</main>

</body>
</html>