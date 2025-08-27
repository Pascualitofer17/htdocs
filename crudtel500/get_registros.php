<?php
include 'conexion.php';

try {
    $stmt = $conn->prepare("SELECT * FROM registros ORDER BY id DESC");
    $stmt->execute();
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode($registros);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>