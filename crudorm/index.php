<?php
// C:\xampp\htdocs\crudorm\index.php
require_once 'Producto.php';

// Manejo de operaciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = new Producto();
    
    if (!empty($_POST['id'])) {
        $producto = Producto::find($_POST['id']);
    }
    
    $producto->nombre = $_POST['nombre'];
    $producto->precio = $_POST['precio'];
    $producto->stock = $_POST['stock'];
    $producto->save();
    
    header("Location: index.php");
    exit;
}

// Eliminar producto
if (isset($_GET['delete'])) {
    $producto = Producto::find($_GET['delete']);
    if ($producto) {
        $producto->delete();
    }
    header("Location: index.php");
    exit;
}

// Obtener todos los productos
$productos = Producto::all();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD ORM - SQL Server</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Administrador de Productos</h1>
        
        <!-- Formulario para crear/editar -->
        <form method="POST" class="mb-5 p-4 border rounded">
            <input type="hidden" name="id" value="<?= isset($_GET['edit']) ? $_GET['edit'] : '' ?>">
            
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required 
                       value="<?= isset($_GET['edit']) ? Producto::find($_GET['edit'])->nombre : '' ?>">
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" class="form-control" required 
                           value="<?= isset($_GET['edit']) ? Producto::find($_GET['edit'])->precio : '' ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" required 
                           value="<?= isset($_GET['edit']) ? Producto::find($_GET['edit'])->stock : '' ?>">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <?= isset($_GET['edit']) ? 'Actualizar' : 'Crear' ?> Producto
            </button>
            
            <?php if (isset($_GET['edit'])): ?>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            <?php endif; ?>
        </form>

        <!-- Lista de productos -->
        <h2>Lista de Productos</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Fecha Creación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $prod): ?>
                <tr>
                    <td><?= $prod->id ?></td>
                    <td><?= htmlspecialchars($prod->nombre) ?></td>
                    <td>$<?= number_format($prod->precio, 2) ?></td>
                    <td><?= $prod->stock ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($prod->fecha_creacion)) ?></td>
                    <td>
                        <a href="index.php?edit=<?= $prod->id ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="index.php?delete=<?= $prod->id ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>