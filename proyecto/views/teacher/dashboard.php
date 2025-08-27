<!-- views/teacher/dashboard.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2>Panel del Docente</h2>
    <ul>
        <li><a href="<?= BASE_URL; ?>index.php?action=uploadDocument">Subir Documento</a></li>
        <li><a href="<?= BASE_URL; ?>index.php?action=manageDocuments">Gestionar Documentos</a></li>
        <!-- Puedes agregar enlaces para crear materias y carreras -->
    </ul>
</div>

<?php include 'views/partials/footer.php'; ?>
