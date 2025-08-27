<!-- views/teacher/manage_documents.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2>Mis Documentos</h2>
    <?php if (!empty($documents)): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Materia</th>
                    <th>Carrera</th>
                    <th>Fecha de Subida</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($documents as $doc): ?>
                    <tr>
                        <td><?= $doc['title']; ?></td>
                        <td><?= $doc['subject_name']; ?></td>
                        <td><?= $doc['career_name']; ?></td>
                        <td><?= $doc['upload_date']; ?></td>
                        <td>
                            <a href="<?= BASE_URL . $doc['file_path']; ?>" target="_blank" class="btn btn-info btn-sm">Ver</a>
                            <a href="<?= BASE_URL; ?>index.php?action=editDocument&id=<?= $doc['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="<?= BASE_URL; ?>index.php?action=deleteDocument&id=<?= $doc['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este documento?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No ha subido ningún documento aún.</p>
    <?php endif; ?>
</div>

<?php include 'views/partials/footer.php'; ?>
