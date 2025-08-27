<?php
// get_document.php
include '../db.php';
session_start();

// Establecer el tipo de contenido a JSON
header('Content-Type: application/json');

// Verificar si se ha proporcionado un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID inválido.']);
    exit();
}

$id = intval($_GET['id']);

// Preparar y ejecutar la consulta para obtener los datos del documento
$sql = "SELECT * FROM documentos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$documento = $result->fetch_assoc();

if ($documento) {
    echo json_encode(['success' => true, 'data' => $documento]);
} else {
    echo json_encode(['success' => false, 'message' => 'Documento no encontrado.']);
}
?>
