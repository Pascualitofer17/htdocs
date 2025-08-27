<?php
// view/contact.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
          <!-- Contacto: esta página -->
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="contact.php">Contacto</a>
          </li>
          <!-- Login -->
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>
          <!-- Volver al Inicio (opcional) -->
          <li class="nav-item">
            <a class="nav-link" href="../index.php">Inicio</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

   <div class="container mt-4">
      <h2>Contacto</h2>
      
      <!-- Números de Contacto -->
      <div class="mb-4">
         <h4>Números de Contacto</h4>
         <ul class="list-group">
            <li class="list-group-item">77714818</li>
            <li class="list-group-item">73241949</li>
            <li class="list-group-item">76515343</li>
         </ul>
      </div>

      <!-- Ubicación en Google Maps -->
      <div class="mb-4">
         <h4>Ubicación en Google Maps</h4>
         <div class="ratio ratio-16x9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3842.419483170982!2d-69.07095242594966!3d-15.62263501874701!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915dfbe9475bf659%3A0xe337913e5b22fc8!2sInstituto%20Tecnol%C3%B3gico%20Escuela%20Industrial%20Superior%20Pedro%20Domingo%20Murillo%20IT.%20EISPDM%20Subsede%20Tajani!5e0!3m2!1ses-419!2sbo!4v1739037948950!5m2!1ses-419!2sbo" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
         </div>
      </div>

      <!-- Dirección Física -->
      <div class="mb-4">
         <h4>Dirección</h4>
         <p>
            Provincia Camacho del departamento de La Paz, Municipio de Moco-Moco, localidad Tajani. A 10 minutos de Escoma.
         </p>
      </div>
   </div>

   <!-- Bootstrap JS CDN -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
