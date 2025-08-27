<?php
require_once 'Database.php';

class User {
    public $id;
    public $nombre;
    public $email;
    public $password;
    public $rol;
    public $fecha_registro;

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public static function init() {
        $db = Database::getInstance();
        $sql = "IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='Usuarios' AND xtype='U')
                CREATE TABLE Usuarios (
                    id INT IDENTITY(1,1) PRIMARY KEY,
                    nombre VARCHAR(100) NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    rol VARCHAR(20) DEFAULT 'usuario',
                    fecha_registro DATETIME DEFAULT GETDATE()
                )";
        $db->executeQuery($sql);
    }

    public function save() {
        if ($this->id) {
            if (!empty($this->password)) {
                $sql = "UPDATE Usuarios SET nombre = ?, email = ?, rol = ?, password = ? WHERE id = ?";
                $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
                $params = [$this->nombre, $this->email, $this->rol, $hashedPassword, $this->id];
            } else {
                $sql = "UPDATE Usuarios SET nombre = ?, email = ?, rol = ? WHERE id = ?";
                $params = [$this->nombre, $this->email, $this->rol, $this->id];
            }
        } else {
            $sql = "INSERT INTO Usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)";
            $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
            $params = [$this->nombre, $this->email, $hashedPassword, $this->rol];
        }

        $this->db->executeQuery($sql, $params);

        if (!$this->id) {
            $stmt = $this->db->executeQuery("SELECT SCOPE_IDENTITY() AS id");
            $this->id = $stmt->fetch(PDO::FETCH_OBJ)->id;
        }

        return $this->id;
    }

    public static function find($id) {
        $db = Database::getInstance();
        $sql = "SELECT * FROM Usuarios WHERE id = ?";
        $stmt = $db->executeQuery($sql, [$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            $user = new self();
            $user->id = $data['id'];
            $user->nombre = $data['nombre'];
            $user->email = $data['email'];
            $user->password = $data['password'];  // importante para editar sin perder password
            $user->rol = $data['rol'];
            $user->fecha_registro = $data['fecha_registro'];
            return $user;
        }
        return null;
    }

    public function delete() {
        if ($this->id) {
            $sql = "DELETE FROM Usuarios WHERE id = ?";
            $this->db->executeQuery($sql, [$this->id]);
            return true;
        }
        return false;
    }

    public static function all() {
        $db = Database::getInstance();
        $sql = "SELECT * FROM Usuarios ORDER BY id DESC";
        $stmt = $db->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'User');
    }
}
