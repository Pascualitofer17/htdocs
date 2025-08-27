<?php
// controllers/AuthController.php

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Mostrar formulario de inicio de sesión
    public function login()
    {
        include 'views/auth/login.php';
    }

    // Procesar inicio de sesión
    public function loginProcess()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Obtener el usuario por nombre de usuario
            $user = $this->userModel->getUserByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                if ($user['approved'] == 1) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];

                    // Redirigir al panel correspondiente
                    header('Location: ' . BASE_URL . 'index.php');
                    exit();
                } else {
                    $error = 'Su cuenta aún no ha sido aprobada por un administrador.';
                    include 'views/auth/login.php';
                }
            } else {
                $error = 'Credenciales incorrectas.';
                include 'views/auth/login.php';
            }
        }
    }

    // Mostrar formulario de registro
    public function register()
    {
        include 'views/auth/register.php';
    }

    // Procesar registro
    public function registerProcess()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username   = $_POST['username'];
            $password   = $_POST['password'];
            $email      = $_POST['email'];
            $first_name = $_POST['first_name'];
            $last_name  = $_POST['last_name'];
            $role       = $_POST['role']; // 'teacher' o 'student'

            // Validaciones básicas
            if (empty($username) || empty($password) || empty($email) || empty($role)) {
                $error = 'Todos los campos son obligatorios.';
                include 'views/auth/register.php';
                return;
            }

            // Verificar si el usuario o correo ya existen
            if ($this->userModel->getUserByUsername($username)) {
                $error = 'El nombre de usuario ya está en uso.';
                include 'views/auth/register.php';
                return;
            }

            if ($this->userModel->getUserByEmail($email)) {
                $error = 'El correo electrónico ya está en uso.';
                include 'views/auth/register.php';
                return;
            }

            // Hashear la contraseña
            $hashedPassword = password_hash($password, PASSWORD_ARGON2ID);

            // Crear el usuario
            $this->userModel->createUser([
                'username'   => $username,
                'password'   => $hashedPassword,
                'email'      => $email,
                'first_name' => $first_name,
                'last_name'  => $last_name,
                'role'       => $role,
                'approved'   => 0 // Por defecto, no aprobado
            ]);

            $message = 'Registro exitoso. Su cuenta está pendiente de aprobación.';
            include 'views/auth/login.php';
        }
    }

    // Cerrar sesión
    public function logout()
    {
        // Iniciar la sesión si no está iniciada
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Vaciar todas las variables de sesión
        $_SESSION = array();

        // Si se desea destruir la sesión completamente, también se debe eliminar la cookie de sesión.
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Finalmente, destruir la sesión.
        session_destroy();

        // Redirigir al usuario a la página de inicio de sesión
        header('Location: ' . BASE_URL . 'index.php?action=login');
        exit();
    }
}
?>
