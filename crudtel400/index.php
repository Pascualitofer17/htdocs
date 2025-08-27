<?php
session_start();

// Verificar si el archivo .htaccess existe en el directorio
if (!file_exists('.htaccess')) {
    die('Error: El archivo .htaccess es obligatorio para el funcionamiento de esta aplicación.');
}

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'controllers/userController.php';
$userController = new UserController();
$userController->handleRequest();
?>
