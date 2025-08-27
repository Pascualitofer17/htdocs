<?php

class ControladorRegistro {

    public function CargarRegistro() {
        include "Vistas/modulos/crearUsuario.php";
    }

    public function RegistrarUsuarioC() {
        if (isset($_POST['username'])) {

            // Verificar si el usuario ya existe
            $usuarioExiste = ModeloRegistro::UsuarioExisteM($_POST['username']);

            if ($usuarioExiste) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                    setTimeout(function() {
                        Swal.fire({
                            title: 'Error',
                            text: 'El nombre de usuario ya está en uso. Por favor, elige otro.',
                            icon: 'error',
                            confirmButtonText: 'Intentar de nuevo'
                        }).then(function() {
                            window.location.href = 'index.php?ruta=crearUsuario';
                        });
                    }, 100);
                </script>";
            } else {
                $options = [
                    'memory_cost' => 1 << 17,
                    'time_cost'   => 4,
                    'threads'     => 2
                ];

                $datosC = array(
                    "username" => $_POST['username'],
                    "password" => password_hash($_POST['password'], PASSWORD_ARGON2ID, $options),
                    "nombre" => $_POST['nombre'],
                    "apellidos" => $_POST['apellidos'],
                    "colegio" => $_POST['colegio'],
                    "celular" => $_POST['celular'],
                    "carrera" => $_POST['carrera']
                );

                $respuesta = ModeloRegistro::RegistrarUsuarioM($datosC);

                if ($respuesta == "success") {
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                    echo "<script>
                        setTimeout(function() {
                            Swal.fire({
                                title: '¡Registro exitoso!',
                                text: 'Usuario registrado correctamente.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then(function() {
                                window.location.href = 'index.php';
                            });
                        }, 100);
                    </script>";
                } else {
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                    echo "<script>
                        setTimeout(function() {
                            Swal.fire({
                                title: 'Error',
                                text: 'Hubo un error al registrar el usuario.',
                                icon: 'error',
                                confirmButtonText: 'Intentar de nuevo'
                            }).then(function() {
                                window.location.href = 'index.php?ruta=crearUsuario';
                            });
                        }, 100);
                    </script>";
                }
            }
        }
    }

    public function ObtenerUsuariosC() {
        return ModeloRegistro::ObtenerUsuariosM();
    }

    public function ActualizarUsuarioC() {
        if (isset($_POST['id']) && isset($_POST['username']) && isset($_POST['nombre']) && isset($_POST['apellidos']) && isset($_POST['colegio']) && isset($_POST['celular']) && isset($_POST['carrera'])) {
            $passwordHash = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_ARGON2ID) : null;

            $datosC = array(
                "id" => $_POST['id'],
                "username" => $_POST['username'],
                "password" => $passwordHash,
                "nombre" => $_POST['nombre'],
                "apellidos" => $_POST['apellidos'],
                "colegio" => $_POST['colegio'],
                "celular" => $_POST['celular'],
                "carrera" => $_POST['carrera']
            );

            $respuesta = ModeloRegistro::ActualizarUsuarioM($datosC);

            echo $respuesta === "success" ? "success" : "error";
        }
    }

    public function EliminarUsuarioC() {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            $respuesta = ModeloRegistro::EliminarUsuarioM($id);

            echo $respuesta === "success" ? "success" : "error";
        }
    }
}
