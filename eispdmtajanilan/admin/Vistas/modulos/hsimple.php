<div class="content-wrapper">

    <section class="content-header">
      <h1>
       Gestor de Comunicados
      </h1>
      
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          
          <button class="btn btn-primary" data-toggle="modal" data-target="#CrearImagen">Crear Imagen</button>
        
        </div>
        <div class="box-body">
         
          <table class="table table-bordered table-hover table-striped TB">
              
            <thead>
              
              <tr>
                
                <th>N°</th>
                <th>Imagen</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Orden</th>
                <th>Editar / Eliminar</th>

              </tr>

            </thead>

            <tbody>

             

              <?php

              $item = null;
              $valor = null;

              $verG = HSimpleC::VerHSimpleC($item, $valor);

              foreach ($verG as $key => $value) {
                
                echo ' <tr>
                        <td>'.($key+1).'</td>

                        <td><img src="'.$value["imagen"].'" class="img-thumbnail" width="200px"></td>

                        <td>'.$value["titulo"].'</td>

                        <td>'.$value["descripcion"].'</td>

                        <td><h1>'.$value["orden"].'</h1></td>

                        <td>
                          <div class="btn-group">
                            
                            <button class="btn btn-success EditarHSimple" HSid="'.$value["id"].'" data-toggle="modal" data-target="#EditarHSimple"><i class="fa fa-pencil"></i></button>

                            <button class="btn btn-danger BorrarHSimple" HSid="'.$value["id"].'" HSimagen="'.$value["imagen"].'"><i class="fa fa-times"></i></button>

                          </div>
                        </td>

                      </tr>';

              }

              ?>

            </tbody>

          </table>

        </div>
        <!-- /.box-body -->
      
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>




  <!-- Crear comunicado -->
<script>
function seleccionarOpcion() {
  var select = document.getElementById("opcion");
  var descripcion = document.getElementById("descripcionN");
  var opcionSeleccionada = select.value;
  
  if (opcionSeleccionada === "oculto") {
    descripcion.style.display = "none";
    descripcion.value = "oculto";
  } else {
    descripcion.style.display = "block";
    descripcion.value = "";
  }
}

document.addEventListener("DOMContentLoaded", function() {
  var select = document.getElementById("opcion");
  select.value = "texto";
  seleccionarOpcion();
});
</script>




<div class="modal fade" role="dialog" id="CrearImagen">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" role="form" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="box-body">
            <div class="form-group">
              <h2>Título:</h2>
              <h4>Use la etiqueta <b>&lt;br&gt;</b> para dar salto de línea</h4>
              <input type="text" class="form-control input-lg" name="tituloN" required>
            </div>
            <div class="form-group">
              <h2>Opción:</h2>
              <select name="opcion" id="opcion" onchange="seleccionarOpcion()">
                <option value="texto">Texto personalizado</option>
                <option value="oculto">Oculto</option>
              </select>
            </div>
            <div class="form-group">
              <h2>Descripción:</h2>
              <textarea name="descripcionN" id="descripcionN"></textarea>
            </div>
            <div class="form-group">
              <h2>Orden:</h2>
              <input type="text" class="form-control input-lg" name="ordenN">
            </div>
            <div class="form-group">
              <h2>Imagen:</h2>
              <input type="file" name="imagenN">
              <p class="help-block">Peso máximo permitido: 200 MB</p>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Crear</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
        </div>
        <?php
        $crearG = new HSimpleC();
        $crearG->CrearHSimpleC();
        ?>
      </form>
    </div>
  </div>
</div>


<!-- Editar comunicado -->
<!-- Editar comunicado -->
<script>
function alternarDescripcion() {
  var checkbox = document.getElementById("checkboxED");
  var descripcion = document.getElementById("descripcionED");

  if (checkbox.checked) {
    descripcion.style.display = "none";
    descripcion.value = "oculto";
  } else {
    descripcion.style.display = "block";
    descripcion.value = "";
  }
}
</script>

<div class="modal fade" role="dialog" id="EditarHSimple">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" role="form" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="box-body">
            <div class="form-group">
              <h2>Título:</h2>
              <input type="text" class="form-control input-lg" id="tituloED" name="tituloED" required>
              <input type="hidden" id="HSid" name="HSid">
            </div>
            <div class="form-group">
              <h2>Descripción:</h2>
              <style>
                .checkbox-label {
                  color: green;
                }
                .checkbox-input {
                  width: 20px;
                  height: 20px;
                  margin-right: 5px;
                }
              </style>
              <label for="checkboxED" class="checkbox-label">Seleccione para que esté oculto:</label>
              <input type="checkbox" id="checkboxED" name="checkboxED" value="oculto" onchange="alternarDescripcion()" class="checkbox-input">
            </div>
            <div class="form-group" id="divDescripcion">
              
              <input type="text" class="form-control input-lg" id="descripcionED" name="descripcionED">
            </div>
            <div class="form-group">
              <h2>Orden:</h2>
              <input type="text" class="form-control input-lg" id="ordenED" name="ordenED" required>
            </div>
            <div class="form-group">
              <h2>Imagen:</h2>
              <input type="file" id="imagenED" name="imagenED">
              <p class="help-block">peso máximo permitido 200 MB</p>
              <img src="Vistas/img/default.png" class="img-thumbnail visor" width="300px;"> 
              <input type="hidden" name="imagenActualED" id="imagenActualED">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar Cambios</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Salir</button>
        </div>
        <?php
          $actualizarG = new HSimpleC();
          $actualizarG->ActualizarHSimpleC();
        ?>
      </form>
    </div>
  </div>
</div>
  <?php

  $borrarG = new HSimpleC();
  $borrarG -> BorrarHSimpleC();

  ?>