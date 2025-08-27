<?php
session_start();

$host = 'localhost';
$db = 'movies_app';
$user = 'root'; // Cambia esto si tienes un usuario diferente
$password = ''; // Cambia esto si tienes una contraseña establecida

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$omdb_api_key = '89b4bf37'; // Reemplaza con tu API Key real
?>
