<?php
// controllers/DocumentController.php

class DocumentController
{
    private $documentModel;

    public function __construct()
    {
        $this->documentModel = new Document();
    }

    // Mostrar formulario de subida de documentos
    public function uploadForm()
    {
        // Obtener listas de materias y carreras
        $subjects = $this->documentModel->getAllSubjects();
        $careers = $this->documentModel->getAllCareers();

        include 'views/teacher/upload_document.php';
    }

    // Procesar subida de documentos
    public function uploadProcess()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = $_POST['title'];
            $subject_id = $_POST['subject_id'];
            $career_id = $_POST['career_id'];
            $uploaded_by = $_SESSION['user_id'];

            // Manejo del archivo subido
            if (isset($_FILES['document']) && $_FILES['document']['error'] == 0) {
                $allowed = ['pdf' => 'application/pdf'];
                $filename = $_FILES['document']['name'];
                $filetype = $_FILES['document']['type'];
                $filesize = $_FILES['document']['size'];

                // Verificar extensión y tipo MIME
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                if (!array_key_exists($ext, $allowed) || $filetype != $allowed[$ext]) {
                    $error = 'Formato de archivo inválido. Solo se permiten archivos PDF.';
                    include 'views/teacher/upload_document.php';
                    return;
                }

                // Verificar tamaño del archivo (máximo 5MB)
                $maxsize = 5 * 1024 * 1024;
                if ($filesize > $maxsize) {
                    $error = 'El tamaño del archivo es demasiado grande. Máximo 5MB.';
                    include 'views/teacher/upload_document.php';
                    return;
                }

                // Mover el archivo al directorio de uploads
                $newFilename = uniqid() . '.' . $ext;
                $destination = 'public/uploads/' . $newFilename;
                if (move_uploaded_file($_FILES['document']['tmp_name'], $destination)) {
                    // Guardar en la base de datos
                    $this->documentModel->createDocument([
                        'title' => $title,
                        'file_path' => $destination,
                        'subject_id' => $subject_id,
                        'career_id' => $career_id,
                        'uploaded_by' => $uploaded_by
                    ]);

                    $success = 'Documento subido exitosamente.';
                    include 'views/teacher/upload_document.php';
                } else {
                    $error = 'Hubo un problema al subir el archivo.';
                    include 'views/teacher/upload_document.php';
                }
            } else {
                $error = 'Por favor seleccione un archivo para subir.';
                include 'views/teacher/upload_document.php';
            }
        }
    }

    // Mostrar documentos subidos por el docente
    public function manageDocuments()
    {
        $userId = $_SESSION['user_id'];
        $documents = $this->documentModel->getDocumentsByUser($userId);

        include 'views/teacher/manage_documents.php';
    }

    // Eliminar documento
    public function deleteDocument()
    {
        if (isset($_GET['id'])) {
            $documentId = $_GET['id'];
            $this->documentModel->deleteDocument($documentId);
            header('Location: ' . BASE_URL . 'index.php?action=manageDocuments');
        }
    }

    // Editar documento (mostrar formulario)
    public function editForm()
    {
        if (isset($_GET['id'])) {
            $documentId = $_GET['id'];
            $document = $this->documentModel->getDocumentById($documentId);

            // Verificar que el documento pertenece al docente
            if ($document['uploaded_by'] != $_SESSION['user_id']) {
                header('Location: ' . BASE_URL . 'index.php?action=manageDocuments');
                exit;
            }

            $subjects = $this->documentModel->getAllSubjects();
            $careers = $this->documentModel->getAllCareers();

            include 'views/teacher/edit_document.php';
        }
    }

    // Procesar edición de documento
    public function editProcess()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $documentId = $_POST['id'];
            $title = $_POST['title'];
            $subject_id = $_POST['subject_id'];
            $career_id = $_POST['career_id'];

            // Actualizar en la base de datos
            $this->documentModel->updateDocument([
                'id' => $documentId,
                'title' => $title,
                'subject_id' => $subject_id,
                'career_id' => $career_id
            ]);

            $success = 'Documento actualizado exitosamente.';
            header('Location: ' . BASE_URL . 'index.php?action=manageDocuments');
        }
    }
}
?>
