<?php
include '../db.php';
session_start(); // Iniciar sesión para el uso de CSRF

// Generar un token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Crear nueva materia
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nombre']) && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $nombreMateria = trim($_POST['nombre']);
    
    // Validar si la materia ya existe
    $sqlCheck = "SELECT * FROM materias WHERE nombre = ?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("s", $nombreMateria);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        header("Location: materias.php?error=exists");
        exit();
    }

    // Insertar la nueva materia en la base de datos si no existe
    $sql = "INSERT INTO materias (nombre) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nombreMateria);
    if ($stmt->execute()) {
        header("Location: materias.php?success=1");
        exit();
    } else {
        echo "Error al crear la materia.";
    }
}

// Eliminar materia
if (isset($_GET['delete']) && isset($_GET['csrf_token']) && $_GET['csrf_token'] === $_SESSION['csrf_token']) {
    $id = $_GET['delete'];
    
    // Verificar si la materia está asociada a documentos
    $sqlCheck = "SELECT * FROM documentos WHERE materia = (SELECT nombre FROM materias WHERE id = ?)";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        header("Location: materias.php?error=associated");
        exit();
    }

    // Eliminar la materia de la base de datos
    $sql = "DELETE FROM materias WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: materias.php?deleted=1");
        exit();
    } else {
        echo "Error al eliminar la materia.";
    }
}

// Obtener todas las materias de la base de datos
$sql = "SELECT * FROM materias";
$resultMaterias = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Materias</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    
    <!-- Botón para volver a Subir y Ver PDFs -->
    <div class="mb-3">
        <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Volver a Subir y Ver PDFs</a>
    </div>

    <h1 class="text-center">Gestionar Materias</h1>

    <!-- Mensajes de éxito, error o eliminación -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Materia creada exitosamente.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-danger">Materia eliminada correctamente.</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'exists'): ?>
        <div class="alert alert-warning">La materia ya existe.</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'associated'): ?>
        <div class="alert alert-warning">No se puede eliminar la materia porque está asociada a documentos existentes.</div>
    <?php endif; ?>

    <!-- Formulario para agregar nueva materia -->
    <form action="materias.php" method="POST" class="mb-4">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <div class="row g-3">
            <div class="col-md-8">
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nueva materia" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa fa-plus"></i> Agregar
                </button>
            </div>
        </div>
    </form>

    <!-- Lista de materias existentes -->
    <h2 class="text-center">Materias Existentes</h2>

    <?php if ($resultMaterias->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre de la Materia</th>
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($materia = $resultMaterias->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $materia['nombre']; ?></td>
                            <td>
                                <a href="materias.php?delete=<?php echo $materia['id']; ?>&csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta materia?');">
                                    <i class="fa fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>No hay materias creadas aún.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
