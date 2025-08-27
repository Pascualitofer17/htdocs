<?php
require 'config.php';

// Verificar sesión activa
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Manejar creación de nuevas URLs
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $long_url = $_POST['long_url'];
    $short_url = $_POST['short_url'];

    // Validar entrada
    if (empty($long_url) || empty($short_url)) {
        $error = "Todos los campos son obligatorios";
    } else {
        $stmt = $conn->prepare("SELECT * FROM urls WHERE short_url = ?");
        $stmt->bind_param("s", $short_url);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "El identificador ya está en uso";
        } else {
            $stmt = $conn->prepare("INSERT INTO urls (short_url, long_url) VALUES (?, ?)");
            $stmt->bind_param("ss", $short_url, $long_url);

            if ($stmt->execute()) {
                $success = "URL creada exitosamente: u.eispdmtajani.blog/$short_url";
            } else {
                $error = "Error al crear la URL";
            }
        }
    }
}

// Manejar acciones de edición o eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM urls WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    } elseif ($_POST['action'] === 'edit') {
        $id = $_POST['id'];
        $new_short_url = $_POST['short_url'];
        $new_long_url = $_POST['long_url'];

        $stmt = $conn->prepare("UPDATE urls SET short_url = ?, long_url = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_short_url, $new_long_url, $id);
        $stmt->execute();
    }
}

// Obtener todas las URLs
$result = $conn->query("SELECT * FROM urls");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: #fff;
        }
        .container {
            margin-top: 30px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        .btn-primary, .btn-danger, .btn-warning {
            border-radius: 20px;
        }
        .table {
            color: #333;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center mb-4">Panel de Administración</h1>
    <a href="logout.php" class="btn btn-danger mb-3">Cerrar Sesión</a>

    <div class="card mb-4">
        <div class="card-body">
            <h2>Crear Nueva URL</h2>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="mb-3">
                    <label for="long_url" class="form-label">URL Larga</label>
                    <input type="url" name="long_url" id="long_url" class="form-control" placeholder="https://www.ejemplo.com" required>
                </div>
                <div class="mb-3">
                    <label for="short_url" class="form-label">Identificador Corto</label>
                    <input type="text" name="short_url" id="short_url" class="form-control" placeholder="ejemplo" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Crear URL</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2>Administrar URLs</h2>
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Identificador Corto</th>
                    <th>URL Larga</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['short_url'] ?></td>
                        <td><?= $row['long_url'] ?></td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                            <button class="btn btn-warning btn-sm" onclick="editUrl(<?= $row['id'] ?>, '<?= $row['short_url'] ?>', '<?= $row['long_url'] ?>')">Editar</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editUrl(id, shortUrl, longUrl) {
    const newShortUrl = prompt("Nuevo identificador corto:", shortUrl);
    const newLongUrl = prompt("Nueva URL larga:", longUrl);

    if (newShortUrl && newLongUrl) {
        const form = document.createElement("form");
        form.method = "POST";

        form.innerHTML = `
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="${id}">
            <input type="hidden" name="short_url" value="${newShortUrl}">
            <input type="hidden" name="long_url" value="${newLongUrl}">
        `;

        document.body.appendChild(form);
        form.submit();
    }
}
</script>
</body>
</html>
