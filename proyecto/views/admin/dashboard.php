<!-- views/admin/dashboard.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2>Panel de Administración</h2>
    <ul>
        <li><a href="<?= BASE_URL; ?>index.php?action=manageUsers">Gestionar Usuarios</a></li>
        <!-- Agrega más enlaces según las funcionalidades -->
    </ul>
</div>

<?php include 'views/partials/footer.php'; ?>
