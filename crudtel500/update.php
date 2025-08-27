<?php
include 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'];
$nombre = $data['nombre'];
$email = $data['email'];
$telefono = $data['telefono'];

try {
    $stmt = $conn->prepare("UPDATE registros SET nombre = :nombre, email = :email, telefono = :telefono WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telefono', $telefono);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Registro actualizado exitosamente']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar registro: ' . $e->getMessage()]);
}
?>