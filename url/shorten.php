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

// Procesar solicitud de acortamiento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $long_url = $_POST['long_url'];
    $short_url = $_POST['short_url'];

    // Validar entrada
    if (empty($long_url) || empty($short_url)) {
        echo json_encode(['error' => 'Todos los campos son obligatorios']);
        exit;
    }

    // Verificar si el short_url ya existe
    $check_sql = "SELECT * FROM urls WHERE short_url = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $short_url);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['error' => 'El identificador ya está en uso']);
        exit;
    }

    // Insertar en la base de datos
    $sql = "INSERT INTO urls (short_url, long_url) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $short_url, $long_url);

    if ($stmt->execute()) {
        echo json_encode(['success' => "URL acortada: u.eispdmtajani.blog/$short_url"]);
    } else {
        echo json_encode(['error' => 'Error al guardar la URL']);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
