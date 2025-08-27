<?php
// controllers/StudentController.php

class StudentController
{
    private $documentModel;
    private $commentModel;

    public function __construct()
    {
        $this->documentModel = new Document();
        $this->commentModel = new Comment();
    }

    // Mostrar documentos con filtros
    public function viewDocuments()
    {
        $filters = [];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $filters['title'] = $_POST['title'] ?? '';
            $filters['subject_id'] = $_POST['subject_id'] ?? '';
            $filters['career_id'] = $_POST['career_id'] ?? '';
        }

        $documents = $this->documentModel->getDocuments($filters);
        $subjects = $this->documentModel->getAllSubjects();
        $careers = $this->documentModel->getAllCareers();

        include 'views/student/view_documents.php';
    }

    // Ver detalles de un documento y comentarios
    public function viewDocument()
    {
        if (isset($_GET['id'])) {
            $documentId = $_GET['id'];
            $document = $this->documentModel->getDocumentById($documentId);
            $comments = $this->commentModel->getCommentsByDocument($documentId);

            include 'views/student/document_details.php';
        }
    }

    // Procesar comentario
    public function addComment()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $documentId = $_POST['document_id'];
            $commentText = $_POST['comment'];
            $userId = $_SESSION['user_id'];

            $this->commentModel->createComment([
                'document_id' => $documentId,
                'user_id' => $userId,
                'comment' => $commentText
            ]);

            header('Location: ' . BASE_URL . 'index.php?action=viewDocument&id=' . $documentId);
        }
    }
}
?>
