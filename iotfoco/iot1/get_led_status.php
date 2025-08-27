<?php
// Configuración de la base de datos
$servername = "localhost";
$dBUsername = "pascuali_tofer";
$dBPassword = "@1pascualitofer";
$dBName = "pascuali_focos";

$conn = mysqli_connect($servername, $dBUsername, $dBPassword, $dBName);

if (!$conn) {
    die(json_encode(['error' => 'Connection failed']));
}

$led_id = isset($_GET['led_id']) ? intval($_GET['led_id']) : 0;

if ($led_id >= 1 && $led_id <= 4) {
    $sql = "SELECT * FROM LED_status WHERE id = $led_id";
    $result = mysqli_query($conn, $sql);
    
    if ($row = mysqli_fetch_assoc($result)) {
        header('Content-Type: application/json');
        echo json_encode($row);
    }
}

mysqli_close($conn);
?>