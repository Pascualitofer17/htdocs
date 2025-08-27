<?php
session_start();

$servername = "localhost";
$username = "pascuali_tofer";
$password = "@1pascualitofer";
$dbname = "pascuali_url";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
