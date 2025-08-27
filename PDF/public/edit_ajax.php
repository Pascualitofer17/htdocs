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
$fileExtension = $documento['tipo_archivo'];
$updateFile = false;

// Si se subió un nuevo archivo
if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['archivo']['tmp_name'];
    $fileName = $_FILES['archivo']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Verificar si es un archivo permitido
    $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'mp4', 'avi', 'jpg', 'jpeg', 'png', 'gif'];
    if (in_array($fileExtension, $allowedExtensions)) {
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadFileDir = "../files/";
        $dest_path = $uploadFileDir . $newFileName;

        // Mover el archivo subido al directorio deseado
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $updateFile = true;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al mover el archivo al servidor.']);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Formato de archivo no soportado.']);
        exit();
    }
}

// Actualizar la base de datos
if ($updateFile) {
    $sqlUpdate = "UPDATE documentos SET titulo = ?, materia_id = ?, carrera_id = ?, tipo_archivo = ?, archivo = ? WHERE id = ?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("sssssi", $titulo, $materia, $carrera, $fileExtension, $newFileName, $id);
} else {
    $sqlUpdate = "UPDATE documentos SET titulo = ?, materia_id = ?, carrera_id = ? WHERE id = ?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("sssi", $titulo, $materia, $carrera, $id);
}

if ($stmt->execute()) {
    // Si se actualizó el archivo, eliminar el archivo antiguo
    if ($updateFile && !empty($documento['archivo'])) {
        $oldFilePath = "../files/" . $documento['archivo'];
        if (file_exists($oldFilePath)) {
            unlink($oldFilePath);
        }
    }
    $response = ['success' => true, 'message' => 'Documento actualizado exitosamente.'];
    if ($updateFile) {
        $response['new_file_name'] = $newFileName;
    }
    echo json_encode($response);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar el documento.']);
}
?>
