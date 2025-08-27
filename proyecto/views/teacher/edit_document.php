<!-- views/teacher/edit_document.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2>Editar Documento</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>
    <form action="<?= BASE_URL; ?>index.php?action=editProcess" method="POST">
        <input type="hidden" name="id" value="<?= $document['id']; ?>">
        <div class="form-group">
            <label for="title">Título del Documento:</label>
            <input type="text" name="title" class="form-control" value="<?= $document['title']; ?>" required>
        </div>
        <div class="form-group">
            <label for="subject_id">Materia:</label>
            <select name="subject_id" class="form-control" required>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= $subject['id']; ?>" <?= $document['subject_id'] == $subject['id'] ? 'selected' : ''; ?>><?= $subject['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="career_id">Carrera:</label>
            <select name="career_id" class="form-control" required>
                <?php foreach ($careers as $career): ?>
                    <option value="<?= $career['id']; ?>" <?= $document['career_id'] == $career['id'] ? 'selected' : ''; ?>><?= $career['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar Documento</button>
    </form>
</div>

<?php include 'views/partials/footer.php'; ?>
