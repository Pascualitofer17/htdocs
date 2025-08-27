<!-- views/teacher/upload_document.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2>Subir Documento</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success; ?></div>
    <?php endif; ?>
    <form action="<?= BASE_URL; ?>index.php?action=uploadProcess" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Título del Documento:</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="subject_id">Materia:</label>
            <select name="subject_id" class="form-control" required>
                <option value="">Seleccione una materia</option>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= $subject['id']; ?>"><?= $subject['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="career_id">Carrera:</label>
            <select name="career_id" class="form-control" required>
                <option value="">Seleccione una carrera</option>
                <?php foreach ($careers as $career): ?>
                    <option value="<?= $career['id']; ?>"><?= $career['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="document">Archivo PDF:</label>
            <input type="file" name="document" class="form-control-file" accept="application/pdf" required>
        </div>
        <button type="submit" class="btn btn-primary">Subir Documento</button>
    </form>
</div>

<?php include 'views/partials/footer.php'; ?>
