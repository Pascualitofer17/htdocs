<?php
$servername = "localhost";
$username = "pascuali_tofer";
$password = "@1pascualitofer";
$dbname = "pascuali_url";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener el identificador corto de la URL
$short_url = basename($_SERVER['REQUEST_URI']);

$sql = "SELECT long_url FROM urls WHERE short_url = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $short_url);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    header("Location: " . $row['long_url']);
    exit;
} else {
    echo "URL no encontrada.";
}
?>
