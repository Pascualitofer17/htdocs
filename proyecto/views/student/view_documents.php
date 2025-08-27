<!-- views/student/view_documents.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2>Documentos Disponibles</h2>

    <form method="POST" action="<?= BASE_URL; ?>index.php?action=viewDocuments">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="title">Título:</label>
                <input type="text" name="title" class="form-control" value="<?= $_POST['title'] ?? ''; ?>">
            </div>
            <div class="form-group col-md-4">
                <label for="subject_id">Materia:</label>
                <select name="subject_id" class="form-control">
                    <option value="">Todas las materias</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= $subject['id']; ?>" <?= (isset($_POST['subject_id']) && $_POST['subject_id'] == $subject['id']) ? 'selected' : ''; ?>><?= $subject['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label for="career_id">Carrera:</label>
                <select name="career_id" class="form-control">
                    <option value="">Todas las carreras</option>
                    <?php foreach ($careers as $career): ?>
                        <option value="<?= $career['id']; ?>" <?= (isset($_POST['career_id']) && $_POST['career_id'] == $career['id']) ? 'selected' : ''; ?>><?= $career['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>

    <br>

    <?php if (!empty($documents)): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Materia</th>
                    <th>Carrera</th>
                    <th>Docente</th>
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
                        <td><?= $doc['first_name'] . ' ' . $doc['last_name']; ?></td>
                        <td><?= $doc['upload_date']; ?></td>
                        <td>
                            <a href="<?= BASE_URL; ?>index.php?action=viewDocument&id=<?= $doc['id']; ?>" class="btn btn-info btn-sm">Ver</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No se encontraron documentos con los criterios de búsqueda especificados.</p>
    <?php endif; ?>
</div>

<?php include 'views/partials/footer.php'; ?>
