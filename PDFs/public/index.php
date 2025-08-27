<?php
// index.php
// Incluir la conexión a la base de datos
include '../db.php';

// Obtener las materias y carreras para los selectores y checkboxes
$sqlMaterias = "SELECT * FROM materias";
$resultMaterias = $conn->query($sqlMaterias);

$sqlCarreras = "SELECT * FROM carreras";
$resultCarreras = $conn->query($sqlCarreras);

// Obtener los documentos PDF filtrados (filtrar por checkboxes)
$materiasSeleccionadas = isset($_GET['materias']) ? $_GET['materias'] : [];
$carrerasSeleccionadas = isset($_GET['carreras']) ? $_GET['carreras'] : [];

// Construir la consulta para obtener documentos, usando parámetros preparados
$sql = "SELECT * FROM documentos WHERE 1=1";
$filterValues = [];

// Filtrar por materias seleccionadas
if (!empty($materiasSeleccionadas)) {
    $placeholders = implode(',', array_fill(0, count($materiasSeleccionadas), '?'));
    $sql .= " AND materia IN ($placeholders)";
    $filterValues = array_merge($filterValues, $materiasSeleccionadas);
}

// Filtrar por carreras seleccionadas
if (!empty($carrerasSeleccionadas)) {
    $placeholders = implode(',', array_fill(0, count($carrerasSeleccionadas), '?'));
    $sql .= " AND carrera IN ($placeholders)";
    $filterValues = array_merge($filterValues, $carrerasSeleccionadas);
}

// Preparar la consulta con los filtros
$stmt = $conn->prepare($sql);
if (!empty($filterValues)) {
    $types = str_repeat('s', count($filterValues));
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
    <title>Subir y Ver PDFs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos personalizados */
        .card {
            border: 2px solid black;
            border-radius: 10px;
            padding: 5px;
            background-color: white;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .pdf-preview {
            width: 100%;
            position: relative;
            padding-top: 75%; /* Ajustado para una mejor proporción */
            border: 2px solid #999;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 0;
        }
        .pdf-preview iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }
        .description-container {
            background-color: #007bff;
            padding: 15px;
            border-radius: 5px;
            color: white;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: -1px;
        }
        .btn-group .btn {
            flex: 1;
            margin: 0;
        }
        @media (max-width: 576px) {
            .pdf-preview {
                padding-top: 100%; /* Mantener cuadrado en pantallas pequeñas */
            }
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4 text-center">Subir y Ver PDFs</h1>

    <!-- Botones para redirigir a Materias y Carreras -->
    <div class="mb-4 d-flex justify-content-center flex-wrap">
        <a href="materias.php" class="btn btn-secondary me-2 mb-2">Gestionar Materias</a>
        <a href="carreras.php" class="btn btn-secondary mb-2">Gestionar Carreras</a>
    </div>
    
    <!-- Formulario para subir PDFs -->
    <form action="upload.php" method="POST" enctype="multipart/form-data" class="mb-5">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <div class="row g-3">
            <!-- Primera fila: Título y Materia -->
            <div class="col-12 col-md-6">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control" id="titulo" name="titulo" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="materia_subir" class="form-label">Materia</label>
                <select class="form-select" id="materia_subir" name="materia" required>
                    <option value="">Seleccionar Materia</option>
                    <?php while ($materia = $resultMaterias->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($materia['nombre']); ?>"><?php echo htmlspecialchars($materia['nombre']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <!-- Segunda fila: Carrera y PDF -->
            <div class="col-12 col-md-6">
                <label for="carrera_subir" class="form-label">Carrera</label>
                <select class="form-select" id="carrera_subir" name="carrera" required>
                    <option value="">Seleccionar Carrera</option>
                    <?php while ($carrera = $resultCarreras->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($carrera['nombre']); ?>"><?php echo htmlspecialchars($carrera['nombre']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label for="pdf" class="form-label">Selecciona el PDF</label>
                <input type="file" class="form-control" id="pdf" name="pdf" accept="application/pdf" required>
            </div>
        </div>
        <!-- Botón en una fila separada, centrado en pantallas grandes -->
        <div class="mt-3 d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Subir PDF</button>
        </div>
    </form>
    
    <hr>

    <!-- Filtros por Materia y Carrera con checkboxes -->
    <h2 class="mb-4 text-center">Documentos PDF Subidos</h2>

    <form class="filter-checkbox mb-4" method="GET" action="index.php">
        <div class="row">
            <!-- Filtrar por Carrera -->
            <div class="col-12 col-md-6 mb-3">
                <h5>Filtrar por Carrera</h5>
                <?php
                $resultCarreras->data_seek(0); // Reiniciar el puntero para volver a iterar sobre las carreras
                while ($carrera = $resultCarreras->fetch_assoc()): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="carreras[]" value="<?php echo htmlspecialchars($carrera['nombre']); ?>"
                            <?php if (in_array($carrera['nombre'], $carrerasSeleccionadas)) echo 'checked'; ?>>
                        <label class="form-check-label"><?php echo htmlspecialchars($carrera['nombre']); ?></label>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Filtrar por Materia -->
            <div class="col-12 col-md-6 mb-3">
                <h5>Filtrar por Materia</h5>
                <?php
                $resultMaterias->data_seek(0); // Reiniciar el puntero para volver a iterar sobre las materias
                while ($materia = $resultMaterias->fetch_assoc()): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="materias[]" value="<?php echo htmlspecialchars($materia['nombre']); ?>"
                            <?php if (in_array($materia['nombre'], $materiasSeleccionadas)) echo 'checked'; ?>>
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
                        <!-- Contenedor del PDF -->
                        <div class="pdf-preview">
                            <iframe src="../uploads/<?php echo htmlspecialchars($row['archivo']); ?>#toolbar=0&navpanes=0&scrollbar=0" scrolling="no"></iframe>
                        </div>

                        <!-- Contenedor de la descripción debajo del PDF -->
                        <div class="description-container">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['titulo']); ?></h5>
                            <p class="card-text"><strong>Materia:</strong> <?php echo htmlspecialchars($row['materia']); ?></p>
                            <p class="card-text"><strong>Carrera:</strong> <?php echo htmlspecialchars($row['carrera']); ?></p>

                            <!-- Botones alineados en grupo -->
                            <div class="btn-group">
                                <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Ver PDF</a>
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

<!-- Modal para Editar Documento -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <!-- Puedes ajustar el tamaño según necesites -->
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
                  // Reiniciar el puntero para volver a iterar sobre las materias
                  $resultMaterias->data_seek(0);
                  while ($materia = $resultMaterias->fetch_assoc()): ?>
                      <option value="<?php echo htmlspecialchars($materia['nombre']); ?>"><?php echo htmlspecialchars($materia['nombre']); ?></option>
                  <?php endwhile; ?>
              </select>
          </div>

          <div class="mb-3">
              <label for="edit_carrera" class="form-label">Carrera</label>
              <select class="form-select" id="edit_carrera" name="carrera" required>
                  <option value="">Seleccionar Carrera</option>
                  <?php
                  // Reiniciar el puntero para volver a iterar sobre las carreras
                  $resultCarreras->data_seek(0);
                  while ($carrera = $resultCarreras->fetch_assoc()): ?>
                      <option value="<?php echo htmlspecialchars($carrera['nombre']); ?>"><?php echo htmlspecialchars($carrera['nombre']); ?></option>
                  <?php endwhile; ?>
              </select>
          </div>

          <div class="mb-3">
              <label for="edit_pdf" class="form-label">Subir nuevo PDF (opcional)</label>
              <input type="file" class="form-control" id="edit_pdf" name="pdf" accept="application/pdf">
              <small class="form-text text-muted">Dejar en blanco para mantener el PDF actual.</small>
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

<!-- Scripts de Bootstrap y jQuery -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    // Manejar clic en botón "Modificar"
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
                    // Llenar el formulario en la modal con los datos del documento
                    $('#edit_id').val(response.data.id);
                    $('#edit_titulo').val(response.data.titulo);
                    $('#edit_materia').val(response.data.materia);
                    $('#edit_carrera').val(response.data.carrera);
                    // No se carga el PDF actual, solo se ofrece la opción de subir uno nuevo

                    // Mostrar la modal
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
                    card.find('.card-text').eq(0).html('<strong>Materia:</strong> ' + $('#edit_materia').val());
                    card.find('.card-text').eq(1).html('<strong>Carrera:</strong> ' + $('#edit_carrera').val());

                    // Actualizar el iframe si se subió un nuevo PDF
                    if(response.new_file_name){
                        card.find('iframe').attr('src', '../uploads/' + response.new_file_name + '#toolbar=0&navpanes=0&scrollbar=0');
                    }

                    // Cerrar la modal después de un breve retraso
                    setTimeout(function(){
                        $('#editModal').modal('hide');
                        // Limpiar el formulario y alert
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

</body>
</html>
