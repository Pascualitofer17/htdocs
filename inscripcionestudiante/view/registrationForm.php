<?php
// view/registrationForm.php
?>
<div class="card">
  <div class="card-header">
    <h2>Formulario de Inscripción</h2>
  </div>
  <div class="card-body">
    <form action="controller/StudentController.php" method="POST">
      <!-- Datos Personales -->
      <h4>Datos Personales</h4>
      <div class="row mb-3">
        <div class="col-md-6">
          <label for="apellido_paterno" class="form-label">Apellido Paterno</label>
          <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" required>
        </div>
        <div class="col-md-6">
          <label for="apellido_materno" class="form-label">Apellido Materno</label>
          <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" required>
        </div>
      </div>
      <div class="mb-3">
        <label for="nombres" class="form-label">Nombres</label>
        <input type="text" class="form-control" id="nombres" name="nombres" required>
      </div>
      <div class="mb-3">
        <label for="whatsapp" class="form-label">WhatsApp</label>
        <input type="text" class="form-control" id="whatsapp" name="whatsapp" required>
      </div>
      <div class="mb-3">
        <label for="carrera" class="form-label">Carrera</label>
        <select class="form-select" id="carrera" name="carrera">
          <option value="Informática Industrial" selected>Informática Industrial</option>
        </select>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
          <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
        </div>
        <div class="col-md-6">
          <label for="genero" class="form-label">Género</label>
          <select class="form-select" id="genero" name="genero" required>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
            <option value="Otro">Otro</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label for="cedula_identidad" class="form-label">Cédula de Identidad</label>
        <input type="text" class="form-control" id="cedula_identidad" name="cedula_identidad" required>
      </div>
      
      <!-- Datos de Contacto -->
      <h4>Datos de Contacto</h4>
      <div class="mb-3">
        <label for="telefono_movil" class="form-label">Teléfono Móvil</label>
        <input type="text" class="form-control" id="telefono_movil" name="telefono_movil">
      </div>
      <div class="mb-3">
        <label for="correo_electronico" class="form-label">Correo Electrónico (opcional)</label>
        <input type="email" class="form-control" id="correo_electronico" name="correo_electronico">
      </div>
      
      <!-- Información Académica -->
      <h4>Información Académica</h4>
      <div class="mb-3">
        <label for="persona_contacto" class="form-label">Persona de Contacto</label>
        <input type="text" class="form-control" id="persona_contacto" name="persona_contacto">
      </div>
      <div class="mb-3">
        <label for="telefono_contacto" class="form-label">Teléfono de Contacto</label>
        <input type="text" class="form-control" id="telefono_contacto" name="telefono_contacto">
      </div>
      
      <!-- Autorizaciones y Consentimientos -->
      <h4>Autorizaciones y Consentimientos</h4>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="aceptacion_terminos" name="aceptacion_terminos">
        <label class="form-check-label" for="aceptacion_terminos">
          Acepto los términos y condiciones
        </label>
      </div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="autorizacion_datos" name="autorizacion_datos">
        <label class="form-check-label" for="autorizacion_datos">
          Autorizo el tratamiento de mis datos personales
        </label>
      </div>
      
      <button type="submit" class="btn btn-primary">Registrar</button>
    </form>
  </div>
</div>
