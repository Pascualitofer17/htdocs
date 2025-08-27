// Abrir el modal de creación de usuario
document.getElementById('btn-abrir-modal').addEventListener('click', function() {
    var myModal = new bootstrap.Modal(document.getElementById('crearUsuarioModal'), {});
    myModal.show();
});

// Abrir el modal de edición con datos de usuario
function abrirModalEditar(id, username, nombre, apellidos, colegio, celular, carrera) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-username').value = username;
    document.getElementById('edit-nombre').value = nombre;
    document.getElementById('edit-apellidos').value = apellidos;
    document.getElementById('edit-colegio').value = colegio;
    document.getElementById('edit-celular').value = celular;
    document.getElementById('edit-carrera').value = carrera;

    var myModal = new bootstrap.Modal(document.getElementById('editarUsuarioModal'), {});
    myModal.show();
}

// Función para eliminar usuario con confirmación
function eliminarUsuario(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'eliminar-usuario',
                method: 'POST',
                data: { id: id },
                success: function(response) {
                    Swal.fire(
                        '¡Eliminado!',
                        'El usuario ha sido eliminado.',
                        'success'
                    ).then(function() {
                        location.reload();
                    });
                },
                error: function() {
                    Swal.fire(
                        'Error',
                        'Hubo un problema al eliminar el usuario.',
                        'error'
                    );
                }
            });
        }
    });
}
