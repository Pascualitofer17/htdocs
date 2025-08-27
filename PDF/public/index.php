<?php
// index.php
include '../db.php';
session_start(); // Iniciar sesión para el uso de CSRF

// Generar un token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Obtener las materias y carreras para los selectores y checkboxes
$sqlMaterias = "SELECT * FROM materias";
$resultMaterias = $conn->query($sqlMaterias);

$sqlCarreras = "SELECT * FROM carreras";
$resultCarreras = $conn->query($sqlCarreras);

// Obtener los documentos filtrados (filtrar por checkboxes)
$materiasSeleccionadas = isset($_GET['materias']) ? $_GET['materias'] : [];
$carrerasSeleccionadas = isset($_GET['carreras']) ? $_GET['carreras'] : [];

// Construir la consulta para obtener documentos, usando parámetros preparados
$sql = "SELECT * FROM documentos WHERE 1=1";
$filterValues = [];

// Filtrar por materias seleccionadas
if (!empty($materiasSeleccionadas)) {
    $placeholders = implode(',', array_fill(0, count($materiasSeleccionadas), '?'));
    $sql .= " AND materia_id IN ($placeholders)";
    $filterValues = array_merge($filterValues, $materiasSeleccionadas);
}

// Filtrar por carreras seleccionadas
if (!empty($carrerasSeleccionadas)) {
    $placeholders = implode(',', array_fill(0, count($carrerasSeleccionadas), '?'));
    $sql .= " AND carrera_id IN ($placeholders)";
    $filterValues = array_merge($filterValues, $carrerasSeleccionadas);
}

// Preparar la consulta con los filtros
$stmt = $conn->prepare($sql);
if (!empty($filterValues)) {
    $types = str_repeat('i', count($filterValues));
    $stmt->bind_param($types, ...$filterValues);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir y Ver Archivos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { border: 2px solid black; border-radius: 10px; padding: 5px; background-color: white; }
        .card:hover { transform: scale(1.02); }
    </style>
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4 text-center">Subir y Ver Archivos</h1>

    <!-- Botones para redirigir a Materias y Carreras -->
    <div class="mb-4 d-flex justify-content-center flex-wrap">
        <a href="materias.php" class="btn btn-secondary me-2 mb-2">Gestionar Materias</a>
        <a href="carreras.php" class="btn btn-secondary mb-2">Gestionar Carreras</a>
    </div>
    
    <!-- Formulario para subir archivos -->
    <form action="upload.php" method="POST" enctype="multipart/form-data" class="mb-5">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control" id="titulo" name="titulo" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="materia_subir" class="form-label">Materia</label>
                <select class="form-select" id="materia_subir" name="materia" required>
                    <option value="">Seleccionar Materia</option>
                    <?php while ($materia = $resultMaterias->fetch_assoc()): ?>
                        <option value="<?php echo $materia['id']; ?>"><?php echo htmlspecialchars($materia['nombre']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label for="carrera_subir" class="form-label">Carrera</label>
                <select class="form-select" id="carrera_subir" name="carrera" required>
                    <option value="">Seleccionar Carrera</option>
                    <?php while ($carrera = $resultCarreras->fetch_assoc()): ?>
                        <option value="<?php echo $carrera['id']; ?>"><?php echo htmlspecialchars($carrera['nombre']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label for="archivo" class="form-label">Selecciona el Archivo</label>
                <input type="file" class="form-control" id="archivo" name="archivo" required>
            </div>
        </div>
        <div class="mt-3 d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Subir Archivo</button>
        </div>
    </form>
    
    <hr>

    <!-- Filtros por Materia y Carrera con checkboxes -->
    <h2 class="mb-4 text-center">Documentos Subidos</h2>

    <form class="filter-checkbox mb-4" method="GET" action="index.php">
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <h5>Filtrar por Carrera</h5>
                <?php
                $resultCarreras->data_seek(0);
                while ($carrera = $resultCarreras->fetch_assoc()): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="carreras[]" value="<?php echo $carrera['id']; ?>"
                            <?php if (in_array($carrera['id'], $carrerasSeleccionadas)) echo 'checked'; ?>>
                        <label class="form-check-label"><?php echo htmlspecialchars($carrera['nombre']); ?></label>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="col-12 col-md-6 mb-3">
                <h5>Filtrar por Materia</h5>
                <?php
                $resultMaterias->data_seek(0);
                while ($materia = $resultMaterias->fetch_assoc()): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="materias[]" value="<?php echo $materia['id']; ?>"
                            <?php if (in_array($materia['id'], $materiasSeleccionadas)) echo 'checked'; ?>>
                        <label class="form-check-label"><?php echo htmlspecialchars($materia['nombre']); ?></label>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary mt-3">Aplicar Filtros</button>
        </div>
    </form>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
                    <div class="card w-100">
                        <div class="pdf-preview">
                            <iframe src="../files/<?php echo htmlspecialchars($row['archivo']); ?>#toolbar=0&navpanes=0&scrollbar=0" scrolling="no"></iframe>
                        </div>
                        <div class="description-container">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['titulo']); ?></h5>
                            <p class="card-text"><strong>Materia:</strong> <?php echo htmlspecialchars($row['materia_id']); ?></p>
                            <p class="card-text"><strong>Carrera:</strong> <?php echo htmlspecialchars($row['carrera_id']); ?></p>
                            <div class="btn-group">
                                <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Ver</a>
                                <button type="button" class="btn btn-warning btn-sm edit-button" data-id="<?php echo $row['id']; ?>">Modificar</button>
                                <a href="delete.php?id=<?php echo $row['id']; ?>&csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este documento?')">Eliminar</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No se han subido documentos aún.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    $('.edit-button').on('click', function(){
        var docId = $(this).data('id');

        // Obtener los datos del documento mediante AJAX
        $.ajax({
            url: 'get_document.php', // Endpoint para obtener los datos del documento
            type: 'GET',
            data: { id: docId },
            dataType: 'json',
            success: function(response){
                if(response.success){
                    $('#edit_id').val(response.data.id);
                    $('#edit_titulo').val(response.data.titulo);
                    $('#edit_materia').val(response.data.materia_id);
                    $('#edit_carrera').val(response.data.carrera_id);
                    $('#editModal').modal('show');
                } else {
                    alert(response.message);
                }
            },
            error: function(){
                alert('Error al obtener los datos del documento.');
            }
        });
    });

    // Manejar envío del formulario de edición
    $('#editForm').on('submit', function(e){
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: 'edit_ajax.php', // Endpoint para procesar la edición
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response){
                if(response.success){
                    $('#editAlert').removeClass('d-none alert-danger').addClass('alert-success').text(response.message);
                    
                    // Actualizar la tarjeta del documento
                    var updatedId = $('#edit_id').val();
                    var card = $('button.edit-button[data-id="' + updatedId + '"]').closest('.card');

                    card.find('.card-title').text($('#edit_titulo').val());
                    card.find('.card-text').eq(0).html('<strong>Materia:</strong> ' + $('#edit_materia').find("option:selected").text());
                    card.find('.card-text').eq(1).html('<strong>Carrera:</strong> ' + $('#edit_carrera').find("option:selected").text());

                    if(response.new_file_name){
                        card.find('iframe').attr('src', '../files/' + response.new_file_name + '#toolbar=0&navpanes=0&scrollbar=0');
                    }

                    setTimeout(function(){
                        $('#editModal').modal('hide');
                        $('#editForm')[0].reset();
                        $('#editAlert').removeClass('alert-success').addClass('d-none').text('');
                    }, 1500);
                } else {
                    $('#editAlert').removeClass('d-none alert-success').addClass('alert-danger').text(response.message);
                }
            },
            error: function(){
                $('#editAlert').removeClass('d-none alert-success').addClass('alert-danger').text('Error al procesar la solicitud.');
            }
        });
    });
});
</script>

<!-- Modal para Editar Documento -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="editModalLabel">Editar Documento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="editForm" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
          <input type="hidden" id="edit_id" name="id">
          
          <div class="mb-3">
              <label for="edit_titulo" class="form-label">Título</label>
              <input type="text" class="form-control" id="edit_titulo" name="titulo" required>
          </div>

          <div class="mb-3">
              <label for="edit_materia" class="form-label">Materia</label>
              <select class="form-select" id="edit_materia" name="materia" required>
                  <option value="">Seleccionar Materia</option>
                  <?php
                  $resultMaterias->data_seek(0);
                  while ($materia = $resultMaterias->fetch_assoc()): ?>
                      <option value="<?php echo $materia['id']; ?>"><?php echo htmlspecialchars($materia['nombre']); ?></option>
                  <?php endwhile; ?>
              </select>
          </div>

          <div class="mb-3">
              <label for="edit_carrera" class="form-label">Carrera</label>
              <select class="form-select" id="edit_carrera" name="carrera" required>
                  <option value="">Seleccionar Carrera</option>
                  <?php
                  $resultCarreras->data_seek(0);
                  while ($carrera = $resultCarreras->fetch_assoc()): ?>
                      <option value="<?php echo $carrera['id']; ?>"><?php echo htmlspecialchars($carrera['nombre']); ?></option>
                  <?php endwhile; ?>
              </select>
          </div>

          <div class="mb-3">
              <label for="edit_archivo" class="form-label">Subir nuevo archivo (opcional)</label>
              <input type="file" class="form-control" id="edit_archivo" name="archivo">
              <small class="form-text text-muted">Dejar en blanco para mantener el archivo actual.</small>
          </div>

          <div id="editAlert" class="alert d-none" role="alert"></div>

          <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary me-2">Actualizar Documento</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>

