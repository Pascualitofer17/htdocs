<?php
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/La_Paz');

$servername = "localhost";
$dBUsername = "pascuali_tofer";
$dBPassword = "@1pascualitofer";
$dBName = "pascuali_dht";

$conn = new mysqli($servername, $dBUsername, $dBPassword, $dBName);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Conexión fallida: ' . $conn->connect_error]));
}

$result = $conn->query("SELECT temperatura, humedad, DATE_FORMAT(fecha_hora, '%Y-%m-%d %H:%i:%s') as fecha FROM datos_sensor ORDER BY id DESC LIMIT 1");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(['error' => 'No hay datos']);
}

$conn->close();
?>