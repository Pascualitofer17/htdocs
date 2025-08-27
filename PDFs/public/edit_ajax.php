<?php
// edit_ajax.php
include '../db.php';
session_start();

// Establecer el tipo de contenido a JSON
header('Content-Type: application/json');

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Solicitud inválida.']);
    exit();
}

// Verificar el token CSRF
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'Token CSRF inválido.']);
    exit();
}

// Obtener y validar los datos
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
$materia = isset($_POST['materia']) ? trim($_POST['materia']) : '';
$carrera = isset($_POST['carrera']) ? trim($_POST['carrera']) : '';

// Validar campos obligatorios
if ($id <= 0 || empty($titulo) || empty($materia) || empty($carrera)) {
    echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
    exit();
}

// Obtener los datos actuales del documento
$sql = "SELECT * FROM documentos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$documento = $result->fetch_assoc();

if (!$documento) {
    echo json_encode(['success' => false, 'message' => 'Documento no encontrado.']);
    exit();
}

// Inicializar variables para actualización
$newFileName = $documento['archivo'];
$updatePDF = false;

// Si se subió un nuevo PDF
if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
    $pdf = $_FILES['pdf']['name'];
    $pdf_tmp = $_FILES['pdf']['tmp_name'];
    $fileExtension = strtolower(pathinfo($pdf, PATHINFO_EXTENSION));

    // Verificar si es un archivo PDF
    if ($fileExtension === 'pdf') {
        $newFileName = md5(time() . $pdf) . '.' . $fileExtension;
        $target_dir = "../uploads/";
        $target_file = $target_dir . $newFileName;

        // Mover el archivo subido al directorio deseado
        if (move_uploaded_file($pdf_tmp, $target_file)) {
            $updatePDF = true;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al mover el archivo al servidor.']);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Formato de archivo no soportado, solo se permite PDF.']);
        exit();
    }
}

// Actualizar la base de datos
if ($updatePDF) {
    $sqlUpdate = "UPDATE documentos SET titulo = ?, materia = ?, carrera = ?, archivo = ? WHERE id = ?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("ssssi", $titulo, $materia, $carrera, $newFileName, $id);
} else {
    $sqlUpdate = "UPDATE documentos SET titulo = ?, materia = ?, carrera = ? WHERE id = ?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("sssi", $titulo, $materia, $carrera, $id);
}

if ($stmt->execute()) {
    // Si se actualizó el PDF, eliminar el archivo antiguo
    if ($updatePDF && !empty($documento['archivo'])) {
        $oldFilePath = "../uploads/" . $documento['archivo'];
        if (file_exists($oldFilePath)) {
            unlink($oldFilePath);
        }
    }
    // Devolver el nuevo nombre de archivo si se actualizó
    $response = ['success' => true, 'message' => 'Documento actualizado exitosamente.'];
    if ($updatePDF) {
        $response['new_file_name'] = $newFileName;
    }
    echo json_encode($response);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar el documento.']);
}
?>
