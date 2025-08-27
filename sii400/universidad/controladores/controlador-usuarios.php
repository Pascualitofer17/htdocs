<?php

class ControladorUsuarios {

    /**
     * Gestiona el ingreso de un usuario al sistema.
     */
    public function ctrIngresoUsuario() {
        
        if (isset($_POST["ingUsuario"])) {

            $tabla = "usuarios";
            $item = "usuario";
            $valor = $_POST["ingUsuario"];

            $respuesta = ModeloUsuarios::mdlMostrarUsuarios($tabla, $item, $valor);

            if ($respuesta && password_verify($_POST["ingPassword"], $respuesta["password"])) {
                
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION["sesion_iniciada"] = "ok";
                $_SESSION["id"] = $respuesta["id"];
                $_SESSION["nombre"] = $respuesta["nombre"];
                $_SESSION["usuario"] = $respuesta["usuario"];
                $_SESSION["rol"] = $respuesta["rol"];

                // ===============================================================
                // INICIO DE LA MODIFICACIÓN: Alerta de éxito con redirección
                // ===============================================================
                echo '<script>
                    Swal.fire({
                        icon: "success",
                        title: "¡Ingreso Exitoso!",
                        text: "Bienvenido al sistema, ' . $respuesta["nombre"] . '",
                        showConfirmButton: false,
                        timer: 2000
                    }).then(function() {
                        window.location = "inicio";
                    });
                </script>';
                // ===============================================================
                // FIN DE LA MODIFICACIÓN
                // ===============================================================

            } else {
                echo '<br>
                <script>
                    Swal.fire({
                        icon: "error",
                        title: "Error al ingresar",
                        text: "El usuario o la contraseña no son correctos, vuelve a intentarlo.",
                        confirmButtonText: "Cerrar"
                    });
                </script>';
            }
        }
    }
}