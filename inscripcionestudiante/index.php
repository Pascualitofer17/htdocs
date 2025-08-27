<?php
// index.php - Archivo principal de la aplicación
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulario de Inscripción</title>
  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- Menú de navegación -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <!-- Enlace a Sitio Web externo -->
      <a class="navbar-brand" href="https://eispdmtajani.blog/" target="_blank">Sitio Web</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <!-- Inicio: carga el formulario de inscripción -->
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Inicio</a>
          </li>
          <!-- Contacto -->
          <li class="nav-item">
            <a class="nav-link" href="view/contact.php">Contacto</a>
          </li>
          <!-- Login -->
          <li class="nav-item">
            <a class="nav-link" href="view/login.php">Login</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenedor principal donde se carga el formulario de inscripción -->
  <div class="container mt-4">
    <?php include_once 'view/registrationForm.php'; ?>
  </div>

  <!-- Bootstrap JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
