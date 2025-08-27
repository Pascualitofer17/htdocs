<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mayor de 5 Números</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4">Encuentra el Mayor de 5 Números</h1>
        <form action="" method="POST" class="border p-4 bg-white shadow rounded">
            <div class="mb-3">
                <label for="num1" class="form-label">Número 1:</label>
                <input type="number" class="form-control" id="num1" name="num1" required>
            </div>
            <div class="mb-3">
                <label for="num2" class="form-label">Número 2:</label>
                <input type="number" class="form-control" id="num2" name="num2" required>
            </div>
            <div class="mb-3">
                <label for="num3" class="form-label">Número 3:</label>
                <input type="number" class="form-control" id="num3" name="num3" required>
            </div>
            <div class="mb-3">
                <label for="num4" class="form-label">Número 4:</label>
                <input type="number" class="form-control" id="num4" name="num4" required>
            </div>
            <div class="mb-3">
                <label for="num5" class="form-label">Número 5:</label>
                <input type="number" class="form-control" id="num5" name="num5" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Calcular Mayor</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Obtener los números ingresados
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $num3 = $_POST['num3'];
            $num4 = $_POST['num4'];
            $num5 = $_POST['num5'];

            // Encontrar el número mayor usando solo if
            $mayor = $num1; // Asumimos inicialmente que el mayor es el primero
            if ($num2 > $mayor) {
                $mayor = $num2;
            }
            if ($num3 > $mayor) {
                $mayor = $num3;
            }
            if ($num4 > $mayor) {
                $mayor = $num4;
            }
            if ($num5 > $mayor) {
                $mayor = $num5;
            }

            // Mostrar el resultado
            echo "<div class='alert alert-success mt-4 text-center'>El número mayor es: <strong>$mayor</strong></div>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
