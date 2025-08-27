<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "pascuali_tofer";
$password = "@1pascualitofer";
$dbname = "pascuali_url";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar el nuevo usuario
$new_username = "admin2"; // Cambia este nombre de usuario
$new_password = "admin2"; // Cambia esta contraseña

// Verificar si el usuario ya existe
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $new_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    die("El usuario '$new_username' ya existe en la base de datos.");
}

// Hashear la contraseña usando Argon2ID
$hashed_password = password_hash($new_password, PASSWORD_ARGON2ID);

// Insertar el nuevo usuario en la base de datos
$stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
$stmt->bind_param("ss", $new_username, $hashed_password);

if ($stmt->execute()) {
    echo "Usuario '$new_username' creado exitosamente.";
} else {
    echo "Error al crear el usuario: " . $stmt->error;
}

// Cerrar conexiones
$stmt->close();
$conn->close();
?>
