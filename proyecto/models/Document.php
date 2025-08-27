<?php
// models/Document.php

class Document
{
    private $db;

    public function __construct()
    {
        // Conectar a la base de datos
        $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->db->connect_error) {
            die('Error de conexión (' . $this->db->connect_errno . ') '
                . $this->db->connect_error);
        }
    }

    // Crear un nuevo documento
    public function createDocument($data)
    {
        $stmt = $this->db->prepare('INSERT INTO documents (title, file_path, subject_id, career_id, uploaded_by) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param(
            'ssiii',
            $data['title'],
            $data['file_path'],
            $data['subject_id'],
            $data['career_id'],
            $data['uploaded_by']
        );
        return $stmt->execute();
    }

    // Obtener documentos por usuario (docente)
    public function getDocumentsByUser($userId)
    {
        $stmt = $this->db->prepare('SELECT d.*, s.name as subject_name, c.name as career_name FROM documents d JOIN subjects s ON d.subject_id = s.id JOIN careers c ON d.career_id = c.id WHERE d.uploaded_by = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Dentro del método getDocumentById
    public function getDocumentById($id)
    {
        $stmt = $this->db->prepare('SELECT d.*, s.name as subject_name, c.name as career_name, u.first_name, u.last_name
                                    FROM documents d
                                    JOIN subjects s ON d.subject_id = s.id
                                    JOIN careers c ON d.career_id = c.id
                                    JOIN users u ON d.uploaded_by = u.id
                                    WHERE d.id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }


    // Actualizar documento
    public function updateDocument($data)
    {
        $stmt = $this->db->prepare('UPDATE documents SET title = ?, subject_id = ?, career_id = ? WHERE id = ?');
        $stmt->bind_param(
            'siii',
            $data['title'],
            $data['subject_id'],
            $data['career_id'],
            $data['id']
        );
        return $stmt->execute();
    }

    // Eliminar documento
    public function deleteDocument($id)
    {
        // Primero, obtener el path del archivo para eliminarlo del servidor
        $document = $this->getDocumentById($id);
        if ($document) {
            $filePath = $document['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath); // Eliminar el archivo
            }
        }

        $stmt = $this->db->prepare('DELETE FROM documents WHERE id = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    // Obtener todas las carreras
    public function getAllCareers()
    {
        $result = $this->db->query('SELECT * FROM careers');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Obtener todas las materias
    public function getAllSubjects()
    {
        $result = $this->db->query('SELECT * FROM subjects');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Obtener documentos con filtros
    public function getDocuments($filters = [])
    {
        $sql = 'SELECT d.*, s.name as subject_name, c.name as career_name, u.first_name, u.last_name
                FROM documents d
                JOIN subjects s ON d.subject_id = s.id
                JOIN careers c ON d.career_id = c.id
                JOIN users u ON d.uploaded_by = u.id
                WHERE 1=1';

        $params = [];
        $types = '';

        if (!empty($filters['title'])) {
            $sql .= ' AND d.title LIKE ?';
            $params[] = '%' . $filters['title'] . '%';
            $types .= 's';
        }

        if (!empty($filters['subject_id'])) {
            $sql .= ' AND d.subject_id = ?';
            $params[] = $filters['subject_id'];
            $types .= 'i';
        }

        if (!empty($filters['career_id'])) {
            $sql .= ' AND d.career_id = ?';
            $params[] = $filters['career_id'];
            $types .= 'i';
        }

        $stmt = $this->db->prepare($sql);

        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Cerrar la conexión
    public function __destruct()
    {
        $this->db->close();
    }
}
?>
