<?php
require_once 'models/authModel.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new AuthModel();
    }

    public function login($username, $password) {
        $user = $this->model->getUserByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: index.php');
        } else {
            echo "<p>Login failed. Invalid username or password.</p>";
        }
    }

    public function logout() {
        session_destroy();
        header('Location: login.php');
        exit();
    }
}
?>
