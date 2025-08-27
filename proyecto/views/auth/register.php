<!-- views/auth/register.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8 col-lg-6">
            <h2 class="text-center mb-4">Registro de Usuario</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form action="<?= BASE_URL; ?>index.php?action=registerProcess" method="POST">
                <div class="form-group">
                    <label for="username">Nombre de Usuario:</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="first_name">Nombre:</label>
                        <input type="text" name="first_name" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="last_name">Apellidos:</label>
                        <input type="text" name="last_name" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="role">Rol:</label>
                    <select name="role" class="form-control" required>
                        <option value="" disabled selected>Seleccione un rol</option>
                        <option value="student">Estudiante</option>
                        <option value="teacher">Docente</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Registrarse</button>
            </form>
            <p class="text-center mt-3">
                ¿Ya tienes una cuenta? <a href="<?= BASE_URL; ?>index.php?action=login">Inicia sesión aquí</a>
            </p>
        </div>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>
