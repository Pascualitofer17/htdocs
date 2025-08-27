<?php

// Configuración de la API
$api_key = 'TUFuB3N1p3rS3gur@';
$valid_api_key = 'TUFuB3N1p3rS3gur@'; // Asegúrate de comparar las claves de manera segura

// Simulación de base de datos para el estado de los LEDs
$leds = [
    'led1' => 'OFF',
    'led2' => 'OFF',
    'led3' => 'OFF',
    'led4' => 'OFF'
];

// Obtención de parámetros
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// Asegúrate de que se reciba la acción correctamente
if ($action === 'set') {
    // Verificar si la clave API es válida
    if (isset($_POST['api_key']) && $_POST['api_key'] === $valid_api_key) {
        $ledNum = isset($_POST['led']) ? $_POST['led'] : '';
        $state = isset($_POST['state']) ? $_POST['state'] : '';

        if ($ledNum && in_array($state, ['ON', 'OFF'])) {
            // Cambiar el estado del LED
            $leds['led' . $ledNum] = $state;
            echo "LED$ledNum set to $state";
        } else {
            echo "Invalid LED number or state";
        }
    } else {
        echo "Invalid API key";
    }
} elseif ($action === 'get_status') {
    // Enviar el estado de los LEDs en formato JSON
    header('Content-Type: application/json');
    echo json_encode([
        'led1' => $leds['led1'],
        'led2' => $leds['led2'],
        'led3' => $leds['led3'],
        'led4' => $leds['led4'],
        'ip' => $_SERVER['SERVER_ADDR'] // Dirección IP del servidor
    ]);
} else {
    echo "Invalid action";
}

?>
