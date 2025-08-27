<?php
// crearUsuario.php
// Archivo para crear un nuevo usuario directamente en PHP

require_once __DIR__ . '/model/Database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger y sanitizar los datos
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validación básica
    if (empty($username) || empty($password)) {
        $message = "Por favor, completa todos los campos.";
    } else {
        // Hashear la contraseña utilizando Argon2id
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        // Crear la conexión a la base de datos
        $database = new Database();
        $db = $database->getConnection();
        
        // Preparar la consulta para insertar el nuevo usuario
        $query = "INSERT INTO usuarios (username, password) VALUES (?, ?)";
        $stmt = $db->prepare($query);
        if (!$stmt) {
            die("Error en la preparación: " . $db->error);
        }
        
        $stmt->bind_param("ss", $username, $passwordHash);
        
        if ($stmt->execute()) {
            $message = "Usuario creado exitosamente.";
        } else {
            $message = "Error al crear el usuario: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nuevo Usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Crear Nuevo Usuario</h2>
    <?php if ($message): ?>
        <div class="alert alert-info" role="alert">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    <form action="crearUsuario.php" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Usuario</label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Crear Usuario</button>
    </form>
</div>
<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
