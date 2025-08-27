<?php

class ControladorLogin {

    public function CargarLogin() {
        include "Vistas/modulos/login.php"; // Cargar la vista del formulario de login
    }

    public function IngresoUsuariosC() {
        if (isset($_POST['username'])) {
            $datosC = array(
                "username" => $_POST['username'],
                "password" => $_POST['password']
            );

            // Llamada al modelo para verificar el login
            $respuesta = ModeloLogin::VerificarLogin($datosC);

            if ($respuesta['success']) {
                // Verificar si la sesión ya está iniciada antes de llamar a session_start
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                // Guardar el ID de usuario y el nombre de usuario en la sesión
                $_SESSION['user_id'] = $respuesta['user_id'];
                $_SESSION['username'] = $datosC['username']; // Guardar el nombre de usuario

                echo "<script>
                    setTimeout(function() {
                        Swal.fire({
                            title: '¡Ingreso exitoso!',
                            text: 'Has iniciado sesión correctamente.',
                            icon: 'success',
                            confirmButtonText: 'Continuar'
                        }).then(function() {
                            window.location.href = 'index.php';
                        });
                    }, 100);
                </script>";
            } else {
                // Fallo en el inicio de sesión
                echo "<script>
                    setTimeout(function() {
                        Swal.fire({
                            title: 'Error',
                            text: 'Usuario o contraseña incorrecta.',
                            icon: 'error',
                            confirmButtonText: 'Intentar de nuevo'
                        }).then(function() {
                            window.location.href = 'index.php';
                        });
                    }, 100);
                </script>";
            }
        }
    }
}
