<?php
include 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);

$nombre = $data['nombre'];
$email = $data['email'];
$telefono = $data['telefono'];

try {
    $stmt = $conn->prepare("INSERT INTO registros (nombre, email, telefono) VALUES (:nombre, :email, :telefono)");
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telefono', $telefono);
    $stmt->execute();

    $id = $conn->lastInsertId();
    
    echo json_encode(['success' => true, 'id' => $id, 'message' => 'Registro creado exitosamente']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al crear registro: ' . $e->getMessage()]);
}
?>