<?php
// controllers/AdminController.php

class AdminController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Mostrar panel de administración
    public function dashboard()
    {
        include 'views/admin/dashboard.php';
    }

    // Gestionar usuarios pendientes
    public function manageUsers()
    {
        $pendingUsers = $this->userModel->getPendingUsers();
        include 'views/admin/manage_users.php';
    }

    // Aprobar usuario
    public function approveUser()
    {
        if (isset($_GET['id'])) {
            $userId = $_GET['id'];
            $this->userModel->approveUser($userId);

            // Enviar notificación al usuario (puedes implementar una función de correo)
            // mail($userEmail, 'Cuenta Aprobada', 'Su cuenta ha sido aprobada.');

            header('Location: ' . BASE_URL . 'index.php?action=manageUsers');
        }
    }
}
?>
