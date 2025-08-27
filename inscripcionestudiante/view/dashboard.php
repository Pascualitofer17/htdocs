<?php
// view/dashboard.php

session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Incluir la conexión a la base de datos
require_once __DIR__ . '/../model/Database.php';

$database = new Database();
$db = $database->getConnection();

// Consultar todos los estudiantes registrados
$query = "SELECT id, apellido_paterno, apellido_materno, nombres, whatsapp, carrera, fecha_nacimiento, genero, cedula_identidad, fecha_registro, telefono_movil, correo_electronico, persona_contacto, telefono_contacto 
          FROM students ORDER BY id DESC";
$result = $db->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Administración</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- Menú de navegación -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
         <ul class="navbar-nav me-auto">
             <li class="nav-item">
                <a class="nav-link active" href="dashboard.php">Inicio</a>
             </li>
         </ul>
         <ul class="navbar-nav">
             <li class="nav-item">
                <a class="nav-link" href="../controller/logout.php">Cerrar Sesión</a>
             </li>
         </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <h2>Listado de Estudiantes Inscritos</h2>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Nombres</th>
            <th>WhatsApp</th>
            <th>Carrera</th>
            <th>Fecha Nacimiento</th>
            <th>Género</th>
            <th>Cédula Identidad</th>
            <th>Fecha Registro</th>
            <th>Teléfono Móvil</th>
            <th>Correo Electrónico</th>
            <th>Persona Contacto</th>
            <th>Teléfono Contacto</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  echo "<tr>";
                  echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['apellido_paterno']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['apellido_materno']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['nombres']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['whatsapp']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['carrera']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['fecha_nacimiento']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['genero']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['cedula_identidad']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['fecha_registro']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['telefono_movil']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['correo_electronico']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['persona_contacto']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['telefono_contacto']) . "</td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='14'>No se encontraron registros.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
    <!-- Botones para generar reportes -->
    <div class="mt-3">
      <a href="../controller/generarExcel.php" class="btn btn-success">Generar Reporte en Excel</a>
      <a href="../controller/generarPDF.php" class="btn btn-danger">Generar Reporte PDF</a>
    </div>
  </div>

  <!-- Bootstrap JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
