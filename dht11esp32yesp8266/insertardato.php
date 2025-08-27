<?php
header('Content-Type: application/json');
date_default_timezone_set('America/La_Paz');

$servername = "localhost";
$dBUsername = "pascuali_tofer";
$dBPassword = "@1pascualitofer";
$dBName = "pascuali_dht";
$apiKey = "7d3f8a1c5b9e02f4a6d7c0b893e5a1f2";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $receivedKey = $_POST['api_key'] ?? '';
    
    if ($receivedKey !== $apiKey) {
        http_response_code(401);
        die(json_encode(['error' => 'Autenticación fallida']));
    }

    $conn = new mysqli($servername, $dBUsername, $dBPassword, $dBName);
    
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Conexión fallida: ' . $conn->connect_error]));
    }

    $temp = $conn->real_escape_string($_POST['temperatura']);
    $hum = $conn->real_escape_string($_POST['humedad']);

    $sql = "INSERT INTO datos_sensor (temperatura, humedad) VALUES ('$temp', '$hum')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => 'Datos insertados']);
    } else {
        echo json_encode(['error' => 'Error en la consulta: ' . $conn->error]);
    }
    
    $conn->close();
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
}
?>