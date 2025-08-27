<?php 
include '../db.php';
session_start(); // Iniciar sesión para el uso de CSRF

// Generar un token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Obtener el ID del documento a editar y validar el CSRF
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("ID inválido.");
}

// Obtener los datos del documento a editar
$sql = "SELECT * FROM documentos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$documento = $result->fetch_assoc();

if (!$documento) {
    die("Documento no encontrado.");
}

// Obtener las materias y carreras para los selectores
$sqlMaterias = "SELECT * FROM materias";
$resultMaterias = $conn->query($sqlMaterias);

$sqlCarreras = "SELECT * FROM carreras";
$resultCarreras = $conn->query($sqlCarreras);

// Procesar el formulario de actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $titulo = trim($_POST['titulo']);
    $materia = $_POST['materia'];
    $carrera = $_POST['carrera'];

    // Validar si los campos están vacíos
    if (empty($titulo) || empty($materia) || empty($carrera)) {
        echo "Todos los campos son obligatorios.";
        exit();
    }

    // Si se subió un nuevo archivo
    $newFileName = $documento['archivo'];
    if (!empty($_FILES['archivo']['name'])) {
        $fileTmpPath = $_FILES['archivo']['tmp_name'];
        $fileName = $_FILES['archivo']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Verificar si es un archivo permitido
        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'mp4', 'avi', 'jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = "../files/";
            $dest_path = $uploadFileDir . $newFileName;

            // Mover el archivo al servidor
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // Eliminar el archivo anterior si se subió uno nuevo
                $oldFilePath = "../files/" . $documento['archivo'];
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            } else {
                echo "Error al mover el archivo al servidor.";
                exit();
            }
        } else {
            echo "Formato de archivo no soportado.";
            exit();
        }
    }

    // Actualizar en la base de datos
    $sqlUpdate = "UPDATE documentos SET titulo = ?, materia_id = ?, carrera_id = ?, tipo_archivo = ?, archivo = ? WHERE id = ?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("sssssi", $titulo, $materia, $carrera, $fileExtension, $newFileName, $id);

    if ($stmt->execute()) {
        // Redirigir a la página principal después de la actualización
        header("Location: index.php?updated=1");
        exit();
    } else {
        echo "Error al actualizar el documento.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Documento</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4 text-center">Editar Documento</h1>

    <form action="edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <!-- Campo Título -->
        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($documento['titulo']); ?>" required>
        </div>

        <!-- Campo Materia (select) -->
        <div class="mb-3">
            <label for="materia" class="form-label">Materia</label>
            <select class="form-control" id="materia" name="materia" required>
                <?php while ($materia = $resultMaterias->fetch_assoc()): ?>
                    <option value="<?php echo $materia['id']; ?>" <?php if ($materia['id'] == $documento['materia_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($materia['nombre']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Campo Carrera (select) -->
        <div class="mb-3">
            <label for="carrera" class="form-label">Carrera</label>
            <select class="form-control" id="carrera" name="carrera" required>
                <?php while ($carrera = $resultCarreras->fetch_assoc()): ?>
                    <option value="<?php echo $carrera['id']; ?>" <?php if ($carrera['id'] == $documento['carrera_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($carrera['nombre']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Campo Subir nuevo archivo (opcional) -->
        <div class="mb-3">
            <label for="archivo" class="form-label">Subir nuevo archivo (opcional)</label>
            <input type="file" class="form-control" id="archivo" name="archivo">
            <small class="form-text text-muted">Dejar en blanco para mantener el archivo actual.</small>
        </div>

        <!-- Botones de acción -->
        <button type="submit" class="btn btn-primary">Actualizar Documento</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
