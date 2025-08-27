<?php
include '../db.php';
session_start(); // Iniciar sesión para el uso de CSRF

// Generar un token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Obtener el ID del documento a editar y validar el CSRF
$id = $_GET['id'];
if (!isset($id) || !is_numeric($id)) {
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

    // Si se subió un nuevo PDF
    if (!empty($_FILES['pdf']['name'])) {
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
                // Actualizar con el nuevo PDF
                $sqlUpdate = "UPDATE documentos SET titulo = ?, materia = ?, carrera = ?, archivo = ? WHERE id = ?";
                $stmt = $conn->prepare($sqlUpdate);
                $stmt->bind_param("ssssi", $titulo, $materia, $carrera, $newFileName, $id);

                // Eliminar el archivo anterior si se subió uno nuevo
                $oldFilePath = "../uploads/" . $documento['archivo'];
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            } else {
                echo "Error al mover el archivo al servidor.";
                exit();
            }
        } else {
            echo "Formato de archivo no soportado, solo se permite PDF.";
            exit();
        }
    } else {
        // Actualizar sin cambiar el PDF
        $sqlUpdate = "UPDATE documentos SET titulo = ?, materia = ?, carrera = ? WHERE id = ?";
        $stmt = $conn->prepare($sqlUpdate);
        $stmt->bind_param("sssi", $titulo, $materia, $carrera, $id);
    }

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
                    <option value="<?php echo $materia['nombre']; ?>" <?php if ($materia['nombre'] == $documento['materia']) echo 'selected'; ?>>
                        <?php echo $materia['nombre']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Campo Carrera (select) -->
        <div class="mb-3">
            <label for="carrera" class="form-label">Carrera</label>
            <select class="form-control" id="carrera" name="carrera" required>
                <?php while ($carrera = $resultCarreras->fetch_assoc()): ?>
                    <option value="<?php echo $carrera['nombre']; ?>" <?php if ($carrera['nombre'] == $documento['carrera']) echo 'selected'; ?>>
                        <?php echo $carrera['nombre']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Campo Subir nuevo PDF (opcional) -->
        <div class="mb-3">
            <label for="pdf" class="form-label">Subir nuevo PDF (opcional)</label>
            <input type="file" class="form-control" id="pdf" name="pdf" accept="application/pdf">
        </div>

        <!-- Botones de acción -->
        <button type="submit" class="btn btn-primary">Actualizar Documento</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
