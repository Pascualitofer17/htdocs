<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "multimedia_db";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
