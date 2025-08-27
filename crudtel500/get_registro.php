<?php
include 'conexion.php';

$id = $_GET['id'];

try {
    $stmt = $conn->prepare("SELECT * FROM registros WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode($registro);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>