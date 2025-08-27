<?php
require_once 'User.php';

// Inicializar tabla (usar solo una vez)
// User::init();

$userToEdit = null;

// Cargar usuario para editar si se pasa parámetro edit
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $userToEdit = User::find($_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = null;
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $user = User::find($_POST['id']);
    }
    if (!$user) {
        $user = new User();
    }

    $user->nombre = $_POST['nombre'];
    $user->email = $_POST['email'];
    $user->rol = $_POST['rol'];

    if (!empty($_POST['password'])) {
        $user->password = $_POST['password'];
    }

    $user->save();

    // Redirigir a la página principal para limpiar GET y evitar repost
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user = User::find($_GET['delete']);
    if ($user) {
        $user->delete();
    }
    header("Location: index.php");
    exit;
}

$users = User::all();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Gestión de Usuarios - Sin Modal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
        }
        body { background-color: #f8f9fc; }
        .card { border-radius: 15px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,.15); }
        .btn-primary { background-color: var(--primary); border-color: var(--primary); }
        .table thead th { background-color: var(--primary); color: white; }
    </style>
</head>
<body>
<div class="container py-5">

    <div class="row mb-5">
        <div class="col-md-6">
            <h1><?= $userToEdit ? "Editar Usuario" : "Nuevo Usuario" ?></h1>
            <form method="POST" novalidate>
                <input type="hidden" name="id" value="<?= $userToEdit ? $userToEdit->id : '' ?>" />
                <div class="mb-3">
                    <label class="form-label">Nombre Completo</label>
                    <input type="text" name="nombre" class="form-control" required
                        value="<?= $userToEdit ? htmlspecialchars($userToEdit->nombre) : '' ?>" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required
                        value="<?= $userToEdit ? htmlspecialchars($userToEdit->email) : '' ?>" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Rol</label>
                    <select name="rol" class="form-select" required>
                        <option value="usuario" <?= ($userToEdit && $userToEdit->rol == 'usuario') ? 'selected' : '' ?>>Usuario</option>
                        <option value="admin" <?= ($userToEdit && $userToEdit->rol == 'admin') ? 'selected' : '' ?>>Administrador</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="<?= $userToEdit ? 'Dejar en blanco para no cambiar' : 'Obligatorio para nuevos' ?>"
                        <?= $userToEdit ? '' : 'required' ?> />
                </div>
                <button type="submit" class="btn btn-primary"><?= $userToEdit ? "Actualizar" : "Guardar" ?></button>
                <?php if ($userToEdit): ?>
                    <a href="index.php" class="btn btn-secondary ms-2">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <h2>Lista de Usuarios</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= $user->id ?></td>
                                    <td><?= htmlspecialchars($user->nombre) ?></td>
                                    <td><?= htmlspecialchars($user->email) ?></td>
                                    <td>
                                        <span class="badge <?= $user->rol === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                            <?= ucfirst($user->rol) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($user->fecha_registro)) ?></td>
                                    <td>
                                        <a href="index.php?edit=<?= $user->id ?>" class="btn btn-sm btn-warning">Editar</a>
                                        <a href="index.php?delete=<?= $user->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center">No hay usuarios registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
