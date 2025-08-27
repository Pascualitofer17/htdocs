<?php
// controller/StudentController.php

// Incluir la configuración de la base de datos y el modelo del estudiante utilizando rutas absolutas
require_once __DIR__ . '/../model/Database.php';
require_once __DIR__ . '/../model/Student.php';

// Verificar que la clase Student se haya cargado correctamente
if (!class_exists('Student')) {
    die(' ');
}

$redirect = false;
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Crear la conexión a la base de datos
    $database = new Database();
    $db = $database->getConnection();

    // Obtener el número de WhatsApp enviado desde el formulario
    $whatsapp = $_POST['whatsapp'];

    // Verificar si ya existe un registro con ese número de WhatsApp
    $check_query = "SELECT id FROM students WHERE whatsapp = ?";
    $stmt_check = $db->prepare($check_query);
    if (!$stmt_check) {
        die("Error en la preparación: " . $db->error);
    }
    $stmt_check->bind_param("s", $whatsapp);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Si el número ya está registrado, mostramos el mensaje y no se inserta nada
        $mensaje = "Este número de WhatsApp ya se ha registrado anteriormente.";
    } else {
        // No existe duplicado, se procede a registrar
        $student = new Student($db);

        // Asignar los valores recibidos del formulario a las propiedades del objeto Student
        $student->apellido_paterno    = $_POST['apellido_paterno'];
        $student->apellido_materno    = $_POST['apellido_materno'];
        $student->nombres             = $_POST['nombres'];
        $student->whatsapp            = $_POST['whatsapp'];
        $student->carrera             = $_POST['carrera'];
        $student->fecha_nacimiento    = $_POST['fecha_nacimiento'];
        $student->genero              = $_POST['genero'];
        $student->cedula_identidad    = $_POST['cedula_identidad'];
        $student->telefono_movil      = isset($_POST['telefono_movil']) ? $_POST['telefono_movil'] : "";
        $student->correo_electronico  = isset($_POST['correo_electronico']) ? $_POST['correo_electronico'] : "";
        $student->persona_contacto    = isset($_POST['persona_contacto']) ? $_POST['persona_contacto'] : "";
        $student->telefono_contacto   = isset($_POST['telefono_contacto']) ? $_POST['telefono_contacto'] : "";
        $student->aceptacion_terminos = isset($_POST['aceptacion_terminos']) ? 1 : 0;
        $student->autorizacion_datos  = isset($_POST['autorizacion_datos']) ? 1 : 0;

        // Intentar insertar el registro en la base de datos
        if ($student->create()) {
            $mensaje = "Registro exitoso. Se redirigirá a WhatsApp en 5 segundos.<br>Si deseas cancelar la redirección, presiona <strong>Cancelar Redirección</strong>.";
            $redirect = true;
        } else {
            $mensaje = "Error al registrar. Por favor, intente de nuevo.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Registro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Resultado de Registro</h2>
        <div class="alert alert-info" role="alert">
            <?php echo $mensaje; ?>
        </div>
        <?php if ($redirect): ?>
            <button id="cancelBtn" class="btn btn-warning">Cancelar Redirección</button>
        <?php endif; ?>
        <a href="../index.php" class="btn btn-primary">Volver al Formulario</a>
    </div>
    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($redirect): ?>
    <script>
        // Se inicia la redirección automática a WhatsApp en 5 segundos
        var redirectTimer = setTimeout(function(){
            window.location.href = "https://wa.me/59177714818";
        }, 5000);
        // Permitir cancelar la redirección
        document.getElementById("cancelBtn").addEventListener("click", function(){
            clearTimeout(redirectTimer);
            alert("Redirección cancelada.");
        });
    </script>
    <?php endif; ?>
</body>
</html>
