<?php
// models/Comment.php

class Comment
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

    // Crear un nuevo comentario
    public function createComment($data)
    {
        $stmt = $this->db->prepare('INSERT INTO comments (document_id, user_id, comment) VALUES (?, ?, ?)');
        $stmt->bind_param(
            'iis',
            $data['document_id'],
            $data['user_id'],
            $data['comment']
        );
        return $stmt->execute();
    }

    // Obtener comentarios por documento
    public function getCommentsByDocument($documentId)
    {
        $stmt = $this->db->prepare('SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.document_id = ? ORDER BY c.comment_date DESC');
        $stmt->bind_param('i', $documentId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function __destruct()
    {
        $this->db->close();
    }
}
?>
