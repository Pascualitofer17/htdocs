<?php
// Configuración de la base de datos
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Usuario MySQL
define('DB_PASSWORD', ''); // Contraseña MySQL
define('DB_NAME', 'oauth_login');

// Conexión a MySQL
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if ($mysqli === false) {
    die("Error: No se pudo conectar. " . $mysqli->connect_error);
}
?>
