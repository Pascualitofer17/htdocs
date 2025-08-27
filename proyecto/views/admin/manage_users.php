<!-- views/admin/manage_users.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <h2>Usuarios Pendientes de Aprobación</h2>
    <?php if (!empty($pendingUsers)): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre de Usuario</th>
                    <th>Correo Electrónico</th>
                    <th>Rol</th>
                    <th>Fecha de Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingUsers as $user): ?>
                    <tr>
                        <td><?= $user['username']; ?></td>
                        <td><?= $user['email']; ?></td>
                        <td><?= ucfirst($user['role']); ?></td>
                        <td><?= $user['registration_date']; ?></td>
                        <td>
                            <a href="<?= BASE_URL; ?>index.php?action=approveUser&id=<?= $user['id']; ?>" class="btn btn-success btn-sm">Aprobar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay usuarios pendientes de aprobación.</p>
    <?php endif; ?>
</div>

<?php include 'views/partials/footer.php'; ?>
