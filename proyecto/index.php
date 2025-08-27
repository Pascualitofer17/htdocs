<?php
// index.php

require_once 'config/config.php';

// Iniciar la sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Obtener acción de la URL
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

// Controlador de autenticación
$authController = new AuthController();

// Si el usuario no está autenticado
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    // Rutas públicas
    switch ($action) {
        case 'login':
            $authController->login();
            break;
        case 'loginProcess':
            $authController->loginProcess();
            break;
        case 'register':
            $authController->register();
            break;
        case 'registerProcess':
            $authController->registerProcess();
            break;
        case 'logout':
            $authController->logout();
            break;
        default:
            // Usuario no autenticado, mostrar página de inicio o login
            $authController->login();
            break;
    }
    exit(); // Detener el script después de manejar la acción
}

// Si el usuario está autenticado, determinar su rol y rutas
$role = $_SESSION['role'];

// Controladores adicionales
$adminController = new AdminController();
$documentController = new DocumentController();
$studentController = new StudentController();

// Rutas para el administrador
if ($role == 'admin') {
    switch ($action) {
        case 'adminDashboard':
            $adminController->dashboard();
            break;
        case 'manageUsers':
            $adminController->manageUsers();
            break;
        case 'approveUser':
            $adminController->approveUser();
            break;
        case 'logout':
            $authController->logout();
            break;
        // Agrega más acciones según sea necesario
        default:
            $adminController->dashboard();
            break;
    }
    exit();
}

// Rutas para el docente
elseif ($role == 'teacher') {
    switch ($action) {
        case 'teacherDashboard':
            include 'views/teacher/dashboard.php';
            break;
        case 'uploadDocument':
            $documentController->uploadForm();
            break;
        case 'uploadProcess':
            $documentController->uploadProcess();
            break;
        case 'manageDocuments':
            $documentController->manageDocuments();
            break;
        case 'deleteDocument':
            $documentController->deleteDocument();
            break;
        case 'editDocument':
            $documentController->editForm();
            break;
        case 'editProcess':
            $documentController->editProcess();
            break;
        case 'logout':
            $authController->logout();
            break;
        // Agrega más acciones según sea necesario
        default:
            include 'views/teacher/dashboard.php';
            break;
    }
    exit();
}

// Rutas para el estudiante
elseif ($role == 'student') {
    switch ($action) {
        case 'studentDashboard':
            include 'views/student/dashboard.php';
            break;
        case 'viewDocuments':
            $studentController->viewDocuments();
            break;
        case 'viewDocument':
            $studentController->viewDocument();
            break;
        case 'addComment':
            $studentController->addComment();
            break;
        case 'logout':
            $authController->logout();
            break;
        // Agrega más acciones según sea necesario
        default:
            $studentController->viewDocuments();
            break;
    }
    exit();
}

// Si el rol no es reconocido, redirigir al inicio de sesión
else {
    $authController->logout();
    exit();
}
?>
