<?php
include '../db.php'; // Conexión a la base de datos
session_start(); // Iniciar sesión para el uso de CSRF

// Verificar si se ha proporcionado un token CSRF válido
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $titulo = trim($_POST['titulo']);
    $materia = $_POST['materia'];
    $carrera = $_POST['carrera'];

    // Validación básica de campos
    if (empty($titulo) || empty($materia) || empty($carrera)) {
        echo "Todos los campos son obligatorios.";
        exit();
    }

    // Validación y subida del archivo
    if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['pdf']['tmp_name'];
        $fileName = $_FILES['pdf']['name'];
        $fileSize = $_FILES['pdf']['size'];
        $fileType = $_FILES['pdf']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Verificar si es un PDF y si el tamaño es aceptable (límite de 10MB)
        $allowedExtensions = ['pdf'];
        $maxFileSize = 10 * 1024 * 1024; // 10MB

        if (in_array($fileExtension, $allowedExtensions) && $fileSize <= $maxFileSize) {
            $uploadFileDir = '../uploads/';
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;

            // Mover el archivo al servidor
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // Guardar la información en la base de datos
                $sql = "INSERT INTO documentos (titulo, materia, carrera, archivo) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $titulo, $materia, $carrera, $newFileName);

                if ($stmt->execute()) {
                    header('Location: index.php?success=1');
                    exit();
                } else {
                    echo "Error al guardar el documento en la base de datos.";
                }
            } else {
                echo "Error al mover el archivo al servidor.";
            }
        } else {
            echo "Formato de archivo no soportado o archivo demasiado grande (máximo 10MB).";
        }
    } else {
        echo "Error al subir el archivo.";
    }
} else {
    die("Acceso no autorizado.");
}
?>
