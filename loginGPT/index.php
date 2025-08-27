<?php

// Incluir los controladores y modelos
require_once "Controladores/plantillaC.php";
require_once "Controladores/procesarLoginC.php";
require_once "Modelos/procesarLoginM.php";
require_once "Controladores/procesarRegistroC.php";
require_once "Modelos/procesarRegistroM.php";
require_once "Controladores/dashboardC.php";
require_once "Modelos/dashboardM.php";

// Instanciar los controladores
$plantilla = new PlantillaC();
$registro = new ControladorRegistro();
$login = new ControladorLogin();

// Verificar la ruta solicitada
if (isset($_GET['ruta'])) {

    // Manejar las rutas específicas
    switch ($_GET['ruta']) {
        case 'usuarios':
            // Cargar el formulario para crear un nuevo usuario
            $registro->CargarRegistro();
            break;

        case 'guardar-usuario':
            // Llamar al método para registrar un nuevo usuario
            $registro->RegistrarUsuarioC();
            break;

        case 'dashboard':
            // Cargar el dashboard
            $dashboard = new ControladorDashboard();
            $dashboard->CargarDashboard();
            break;

        case 'actualizar-usuario':
            $controladorRegistro = new ControladorRegistro();
            $controladorRegistro->ActualizarUsuarioC();
            break;

        case 'eliminar-usuario':
            $controladorRegistro = new ControladorRegistro();
            $controladorRegistro->EliminarUsuarioC();
            break;

        //default:
            // Si no coincide con ninguna ruta, cargar el login
         //   $login->CargarLogin();
         //   break;

            default:
            // Redirigir a la página de inicio si la ruta no es válida
            header("Location: index.php");
            exit;
    }

} else {
    // Si no hay ruta, cargar la plantilla por defecto (login)
    $plantilla->LlamarPlantilla();
}
