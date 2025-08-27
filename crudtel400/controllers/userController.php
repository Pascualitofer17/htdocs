<?php
require_once 'models/userModel.php';

class UserController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function handleRequest() {
        $action = $_GET['action'] ?? '';
        
        switch($action) {
            case 'create':
                $this->create();
                break;
            case 'edit':
                $this->edit();
                break;
            case 'delete':
                $this->delete();
                break;
            default:
                $this->index();
                break;
        }
    }

    private function index() {
        $users = $this->model->getUsers();
        include 'views/userListView.php';
    }

    private function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = password_hash($_POST['password'], PASSWORD_ARGON2ID);
            $this->model->createUser($username, $password);
            header('Location: index.php');
        } else {
            include 'views/userCreateView.php';
        }
    }

    private function edit() {
        $id = $_GET['id'];
        $user = $this->model->getUserById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = password_hash($_POST['password'], PASSWORD_ARGON2ID);
            $this->model->updateUser($id, $username, $password);
            header('Location: index.php');
        } else {
            include 'views/userEditView.php';
        }
    }

    private function delete() {
        $id = $_GET['id'];
        $this->model->deleteUser($id);
        header('Location: index.php');
    }
}
?>
