$(document).ready(function() {
    // Cargar registros al iniciar
    cargarRegistros();

    // Manejar envío del formulario
    $('#crud-form').on('submit', function(e) {
        e.preventDefault();
        
        const id = $('#id').val();
        const formData = {
            nombre: $('#nombre').val(),
            email: $('#email').val(),
            telefono: $('#telefono').val()
        };

        if (id) {
            // Actualizar registro existente
            formData.id = id;
            $.ajax({
                url: 'update.php',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(formData),
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        resetForm();
                        cargarRegistros();
                    } else {
                        alert(response.message);
                    }
                }
            });
        } else {
            // Crear nuevo registro
            $.ajax({
                url: 'crear.php',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(formData),
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        resetForm();
                        cargarRegistros();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    });

    // Manejar cancelar edición
    $('#btn-cancel').on('click', function() {
        resetForm();
    });

    // Función para cargar registros
    function cargarRegistros() {
        $.ajax({
            url: 'get_registros.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                let html = '';
                data.forEach(registro => {
                    html += `
                        <tr>
                            <td>${registro.id}</td>
                            <td>${registro.nombre}</td>
                            <td>${registro.email}</td>
                            <td>${registro.telefono}</td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${registro.id}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="${registro.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                $('#registros').html(html);

                // Asignar eventos a los botones de editar y eliminar
                $('.edit-btn').on('click', function() {
                    const id = $(this).data('id');
                    editarRegistro(id);
                });

                $('.delete-btn').on('click', function() {
                    const id = $(this).data('id');
                    if (confirm('¿Estás seguro de eliminar este registro?')) {
                        eliminarRegistro(id);
                    }
                });
            }
        });
    }

    // Función para editar registro
    function editarRegistro(id) {
        $.ajax({
            url: 'get_registro.php?id=' + id,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#id').val(data.id);
                $('#nombre').val(data.nombre);
                $('#email').val(data.email);
                $('#telefono').val(data.telefono);
                $('#form-title').text('Editar Registro');
                $('#btn-submit').text('Actualizar');
                $('#btn-cancel').show();
            }
        });
    }

    // Función para eliminar registro
    function eliminarRegistro(id) {
        $.ajax({
            url: 'delete.php',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    cargarRegistros();
                } else {
                    alert(response.message);
                }
            }
        });
    }

    // Función para resetear el formulario
    function resetForm() {
        $('#id').val('');
        $('#crud-form')[0].reset();
        $('#form-title').text('Agregar Nuevo Registro');
        $('#btn-submit').text('Guardar');
        $('#btn-cancel').hide();
    }
});