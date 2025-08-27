<!-- views/student/document_details.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2><?= $document['title']; ?></h2>
    <p><strong>Materia:</strong> <?= $document['subject_name']; ?></p>
    <p><strong>Carrera:</strong> <?= $document['career_name']; ?></p>
    <p><strong>Subido por:</strong> <?= $document['first_name'] . ' ' . $document['last_name']; ?></p>
    <p><strong>Fecha de Subida:</strong> <?= $document['upload_date']; ?></p>

    <div class="embed-responsive embed-responsive-16by9">
        <iframe src="<?= BASE_URL . $document['file_path']; ?>" class="embed-responsive-item" allowfullscreen></iframe>
    </div>

    <hr>

    <h3>Comentarios</h3>

    <?php if (!empty($comments)): ?>
        <?php foreach ($comments as $comment): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <p><strong><?= $comment['username']; ?></strong> comentó el <?= $comment['comment_date']; ?>:</p>
                    <p><?= htmlspecialchars($comment['comment']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No hay comentarios aún.</p>
    <?php endif; ?>

    <hr>

    <h4>Agregar un comentario</h4>

    <form action="<?= BASE_URL; ?>index.php?action=addComment" method="POST">
        <input type="hidden" name="document_id" value="<?= $document['id']; ?>">
        <div class="form-group">
            <textarea name="comment" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enviar Comentario</button>
    </form>

</div>

<?php include 'views/partials/footer.php'; ?>
