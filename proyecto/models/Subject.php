<?php
// models/Subject.php

class Subject
{
    private $db;

    public function __construct()
    {
        $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->db->connect_error) {
            die('Error de conexión (' . $this->db->connect_errno . ') '
                . $this->db->connect_error);
        }
    }

    // Crear una nueva materia
    public function createSubject($data)
    {
        $stmt = $this->db->prepare('INSERT INTO subjects (name, description, career_id, created_by) VALUES (?, ?, ?, ?)');
        $stmt->bind_param(
            'ssii',
            $data['name'],
            $data['description'],
            $data['career_id'],
            $data['created_by']
        );
        return $stmt->execute();
    }

    // Obtener materias por docente
    public function getSubjectsByUser($userId)
    {
        $stmt = $this->db->prepare('SELECT s.*, c.name as career_name FROM subjects s JOIN careers c ON s.career_id = c.id WHERE s.created_by = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Otros métodos como updateSubject, deleteSubject, etc.

    public function __destruct()
    {
        $this->db->close();
    }
}
?>
