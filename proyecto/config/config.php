<?php
// config/config.php

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistema_gestion_documentos');

// Configuración de la URL base
define('BASE_URL', 'http://localhost/proyecto/');

// Iniciar la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Establecer el nivel de reporte de errores (desactivar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoload de clases
spl_autoload_register(function ($class_name) {
    $paths = [
        'controllers/' . $class_name . '.php',
        'models/' . $class_name . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});




?>
