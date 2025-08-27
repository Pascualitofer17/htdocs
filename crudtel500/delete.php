<?php
include 'conexion.php';

$id = $_POST['id'];

try {
    $stmt = $conn->prepare("DELETE FROM registros WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Registro eliminado exitosamente']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar registro: ' . $e->getMessage()]);
}
?>