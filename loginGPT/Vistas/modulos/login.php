<div class="login-box bg-light p-4 shadow rounded" style="max-width: 400px; width: 100%; margin: 100px auto;">
    <div class="text-center mb-4">
        <h3>Iniciar Sesión</h3>
    </div>
    <form action="index.php" method="post">
        <div class="mb-3">
            <label for="username-login" class="form-label">Usuario</label>
            <input type="text" class="form-control" id="username-login" name="username" placeholder="Introduce usuario" required>
        </div>
        <div class="mb-3">
            <label for="password-login" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password-login" name="password" placeholder="Introduce contraseña" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
    </form>
</div>

<?php
$login = new ControladorLogin();
$login->IngresoUsuariosC();
?>
