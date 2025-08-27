<?php
// Configuración de la base de datos
$servername = "mysql.webcindario.com";
$dBUsername = "iotpascual";
$dBPassword = "aWE8LvilL"; // Nota: minúsculas como en tu original
$dBName = "iotpascual";

// Conexión a la base de datos
$conn = mysqli_connect($servername, $dBUsername, $dBPassword, $dBName);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Manejar el cambio de estado via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $response = ['success' => false];
    
    if (isset($_POST['led_id'])) {
        $led_id = (int)$_POST['led_id'];
        
        if ($led_id >= 1 && $led_id <= 4) {
            if ($_POST['action'] === 'toggle') {
                // Obtener estado actual
                $sql = "SELECT status FROM LED_status WHERE id = $led_id";
                $result = mysqli_query($conn, $sql);
                
                if ($row = mysqli_fetch_assoc($result)) {
                    $new_status = $row['status'] ? 0 : 1;
                    
                    // Actualizar estado
                    $update = mysqli_query($conn, "UPDATE LED_status SET status = $new_status WHERE id = $led_id");
                    
                    if ($update) {
                        $response = [
                            'success' => true,
                            'new_status' => $new_status,
                            'message' => $new_status ? 'on' : 'off'
                        ];
                    }
                }
            }
        }
    }
    
    echo json_encode($response);
    exit;
}

// Obtener estados de todos los focos
$sql = "SELECT * FROM LED_status ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
$leds = [];
while ($row = mysqli_fetch_assoc($result)) {
    $leds[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Focos IoT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .led-card {
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        .led-img {
            height: 150px;
            object-fit: contain;
        }
        .btn-toggle {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="text-center mb-4">Control de Focos</h1>
        
        <div class="row">
            <?php foreach ($leds as $led): ?>
            <div class="col-md-3 col-6 mb-4">
                <div class="led-card card h-100">
                    <div class="card-body text-center">
                        <h5>Foco <?= $led['id'] ?></h5>
                        <img src="<?= $led['status'] ? 'led_on.png' : 'led_off.png' ?>" 
                             class="led-img img-fluid my-3" 
                             alt="Foco <?= $led['id'] ?>"
                             id="led-img-<?= $led['id'] ?>">
                        <button class="btn btn-primary btn-toggle" 
                                data-led-id="<?= $led['id'] ?>"
                                data-status="<?= $led['status'] ?>">
                            <?= $led['status'] ? 'Apagar' : 'Encender' ?>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('.btn-toggle').click(function() {
            const button = $(this);
            const ledId = button.data('led-id');
            const currentStatus = button.data('status');
            
            $.ajax({
                url: 'index.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    action: 'toggle',
                    led_id: ledId
                },
                success: function(response) {
                    if (response.success) {
                        // Actualizar imagen
                        const newImgSrc = response.new_status ? 'led_on.png' : 'led_off.png';
                        $('#led-img-' + ledId).attr('src', newImgSrc);
                        
                        // Actualizar botón
                        button.data('status', response.new_status);
                        button.text(response.new_status ? 'Apagar' : 'Encender');
                        
                        console.log('Estado actualizado:', response.message);
                    } else {
                        console.error('Error al actualizar');
                    }
                },
                error: function() {
                    console.error('Error de conexión');
                }
            });
        });
    });
    </script>
</body>
</html>