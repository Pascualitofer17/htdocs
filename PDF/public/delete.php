<?php
include '../db.php'; // Conexión a la base de datos
session_start(); // Iniciar sesión para el uso de CSRF

// Verificar si se ha proporcionado un token CSRF válido
if (!isset($_GET['csrf_token']) || $_GET['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Acceso no autorizado.");
}

// Obtener el ID del documento a eliminar
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("ID inválido.");
}

// Obtener el nombre del archivo del documento para eliminarlo del servidor
$sql = "SELECT archivo FROM documentos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$documento = $result->fetch_assoc();

if ($documento) {
    $archivo = $documento['archivo'];
    $rutaArchivo = "../files/" . $archivo;

    // Eliminar el documento de la base de datos
    $sql = "DELETE FROM documentos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Verificar si el archivo existe y eliminarlo del servidor
        if (file_exists($rutaArchivo)) {
            if (unlink($rutaArchivo)) {
                header("Location: index.php?deleted=1"); // Redirigir después de eliminar
                exit();
            } else {
                echo "Error al eliminar el archivo del servidor.";
            }
        } else {
            echo "Archivo no encontrado en el servidor.";
        }
    } else {
        echo "Error al eliminar el documento de la base de datos.";
    }
} else {
    echo "Documento no encontrado.";
}
?>
