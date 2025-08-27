<?php
include '../db.php'; // Conexión a la base de datos
session_start(); // Iniciar sesión

// Verificar y sanitizar el ID del documento
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("ID inválido o no proporcionado.");
}

// Obtener los datos del documento
$sql = "SELECT * FROM documentos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$documento = $result->fetch_assoc();

if (!$documento) {
    die("Documento no encontrado.");
}

// Determinar la ruta completa del archivo
$file_path = "../files/" . urlencode($documento['archivo']);
$file_type = $documento['tipo_archivo'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Archivo - <?php echo htmlspecialchars($documento['titulo']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 100%;
            padding: 0 15px;
        }
        .embed-responsive {
            width: 100%;
            height: 100vh;
        }
        .embed-responsive iframe, .embed-responsive video, .embed-responsive img {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4 text-center"><?php echo htmlspecialchars($documento['titulo']); ?></h1>

    <!-- Botón para volver a Subir y Ver Archivos -->
    <div class="mb-3">
        <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Volver a Subir y Ver Archivos</a>
    </div>

    <div class="embed-responsive">
        <?php if (in_array($file_type, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'])): ?>
            <iframe src="https://view.officeapps.live.com/op/embed.aspx?src=<?php echo urlencode($file_path); ?>" allowfullscreen></iframe>
        <?php elseif ($file_type === 'mp4' || $file_type === 'avi'): ?>
            <video controls>
                <source src="<?php echo $file_path; ?>" type="video/<?php echo $file_type; ?>">
                Tu navegador no soporta la reproducción de video.
            </video>
        <?php elseif (in_array($file_type, ['jpg', 'jpeg', 'png', 'gif'])): ?>
            <img src="<?php echo $file_path; ?>" alt="Imagen">
        <?php else: ?>
            <p>Tipo de archivo no soportado para visualización en el navegador.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
