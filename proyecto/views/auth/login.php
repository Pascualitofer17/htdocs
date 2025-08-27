<!-- views/auth/login.php -->
<?php include 'views/partials/header.php'; ?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-5">
            <h2 class="text-center mb-4">Iniciar Sesión</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form action="<?= BASE_URL; ?>index.php?action=loginProcess" method="POST">
                <div class="form-group">
                    <label for="username">Nombre de Usuario:</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
            </form>
            <p class="text-center mt-3">
                ¿No tienes una cuenta? <a href="<?= BASE_URL; ?>index.php?action=register">Regístrate aquí</a>
            </p>
        </div>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>
