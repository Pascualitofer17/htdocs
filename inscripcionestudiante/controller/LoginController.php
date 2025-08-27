<?php
// controller/LoginController.php

session_start();

// Incluir la configuración de la base de datos
require_once __DIR__ . '/../model/Database.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger y sanitizar los datos enviados
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "Por favor, completa todos los campos.";
    } else {
        // Crear la conexión a la base de datos
        $database = new Database();
        $db = $database->getConnection();

        // Preparar la consulta para obtener el usuario
        $query = "SELECT id, username, password FROM usuarios WHERE username = ?";
        $stmt = $db->prepare($query);
        if (!$stmt) {
            die("Error en la preparación: " . $db->error);
        }
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Verificar si se encontró el usuario
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Verificar la contraseña usando password_verify (compatible con Argon2id)
            if (password_verify($password, $user['password'])) {
                // Inicio de sesión exitoso: se almacenan los datos en la sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                // Redirigir al dashboard o a la página deseada
                header("Location: ../view/dashboard.php");
                exit();
            } else {
                $message = "Usuario o contraseña incorrecta.";
            }
        } else {
            $message = "Usuario o contraseña incorrecta.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Resultado Login</h2>
        <?php if ($message != ""): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $message; ?>
            </div>
            <a href="../view/login.php" class="btn btn-primary">Volver al Login</a>
        <?php endif; ?>
    </div>
    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
