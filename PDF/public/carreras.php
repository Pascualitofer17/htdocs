<?php
include '../db.php'; // Conexión a la base de datos
session_start(); // Iniciar sesión para el uso de CSRF

// Generar un token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Crear nueva carrera
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nombre']) && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $nombreCarrera = trim($_POST['nombre']);
    
    // Validar si la carrera ya existe
    $sqlCheck = "SELECT * FROM carreras WHERE nombre = ?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("s", $nombreCarrera);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        header("Location: carreras.php?error=exists");
        exit();
    }

    // Insertar la nueva carrera en la base de datos si no existe
    $sql = "INSERT INTO carreras (nombre) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nombreCarrera);
    if ($stmt->execute()) {
        header("Location: carreras.php?success=1");
        exit();
    } else {
        echo "Error al crear la carrera.";
    }
}

// Eliminar carrera
if (isset($_GET['delete']) && isset($_GET['csrf_token']) && $_GET['csrf_token'] === $_SESSION['csrf_token']) {
    $id = $_GET['delete'];
    
    // Eliminar la carrera de la base de datos
    $sql = "DELETE FROM carreras WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: carreras.php?deleted=1");
        exit();
    } else {
        echo "Error al eliminar la carrera.";
    }
}

// Obtener todas las carreras de la base de datos
$sql = "SELECT * FROM carreras";
$resultCarreras = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Carreras</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <!-- Botón para volver a Subir y Ver Archivos -->
    <div class="mb-3">
        <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Volver a Subir y Ver Archivos</a>
    </div>

    <h1 class="text-center">Gestionar Carreras</h1>

    <!-- Mensajes de éxito, error o eliminación -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Carrera creada exitosamente.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-danger">Carrera eliminada correctamente.</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'exists'): ?>
        <div class="alert alert-warning">La carrera ya existe.</div>
    <?php endif; ?>

    <!-- Formulario para agregar nueva carrera -->
    <form action="carreras.php" method="POST" class="mb-4">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <div class="row g-3">
            <div class="col-md-8">
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nueva carrera" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa fa-plus"></i> Agregar
                </button>
            </div>
        </div>
    </form>

    <!-- Lista de carreras existentes -->
    <h2 class="text-center">Carreras Existentes</h2>

    <?php if ($resultCarreras->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre de la Carrera</th>
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($carrera = $resultCarreras->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $carrera['nombre']; ?></td>
                            <td>
                                <a href="carreras.php?delete=<?php echo $carrera['id']; ?>&csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta carrera?');">
                                    <i class="fa fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>No hay carreras creadas aún.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
