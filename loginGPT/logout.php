<?php
session_start(); // Iniciar la sesión para poder destruirla

// Destruir todas las sesiones
session_unset(); // Liberar todas las variables de sesión
session_destroy(); // Destruir la sesión completamente

// Mostrar alerta de cierre de sesión exitoso
echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
echo "<script>
    setTimeout(function() {
        Swal.fire({
            title: '¡Cierre de sesión!',
            text: 'Has cerrado sesión correctamente.',
            icon: 'info',
            confirmButtonText: 'Aceptar'
        }).then(function() {
            window.location.href = 'index.php'; // Redirigir al formulario de login
        });
    }, 100); // Retraso de 0.1 segundos
</script>";
?>
