<?php
// models/User.php

class User
{
    private $db;

    public function __construct()
    {
        // Conectar a la base de datos utilizando las constantes definidas en config.php
        $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Verificar conexión
        if ($this->db->connect_error) {
            die('Error de conexión (' . $this->db->connect_errno . ') '
                . $this->db->connect_error);
        }
    }

    // Obtener usuario por nombre de usuario
    public function getUserByUsername($username)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Obtener usuario por correo electrónico
    public function getUserByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Crear un nuevo usuario
    public function createUser($data)
    {
        $stmt = $this->db->prepare('INSERT INTO users (username, password, email, role, first_name, last_name, approved) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param(
            'ssssssi',
            $data['username'],
            $data['password'],
            $data['email'],
            $data['role'],
            $data['first_name'],
            $data['last_name'],
            $data['approved']
        );
        return $stmt->execute();
    }

    // Actualizar usuario
    public function updateUser($data)
    {
        $stmt = $this->db->prepare('UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ? WHERE id = ?');
        $stmt->bind_param(
            'ssssi',
            $data['username'],
            $data['email'],
            $data['first_name'],
            $data['last_name'],
            $data['id']
        );
        return $stmt->execute();
    }

    // Aprobar usuario
    public function approveUser($id)
    {
        $stmt = $this->db->prepare('UPDATE users SET approved = 1 WHERE id = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    // Eliminar usuario
    public function deleteUser($id)
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    // Obtener usuario por ID
    public function getUserById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Obtener todos los usuarios pendientes de aprobación
    public function getPendingUsers()
    {
        $result = $this->db->query('SELECT * FROM users WHERE approved = 0');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Obtener todos los usuarios
    public function getAllUsers()
    {
        $result = $this->db->query('SELECT * FROM users');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Cerrar la conexión
    public function __destruct()
    {
        $this->db->close();
    }
}
?>
