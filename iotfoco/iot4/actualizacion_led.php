<?php
$servidor = "mysql.webcindario.com";
$usuario_bd = "iotpascual";
$contrasena_bd = "aWE8LvilL";
$nombre_bd = "iotpascual";

$conexion = mysqli_connect($servidor, $usuario_bd, $contrasena_bd, $nombre_bd);

if (!$conexion) {
    die("Error conexión: " . mysqli_connect_error());
}

// Consultar estado de múltiples LEDs (hasta 4)
if (isset($_POST['consultar_estado_led'])) {
    $ids = explode(",", $_POST['consultar_estado_led']);
    $respuesta = [];
    
    foreach($ids as $id){
        $resultado = mysqli_query($conexion, "SELECT estado FROM estado_leds WHERE id = '$id';");
        $fila = mysqli_fetch_assoc($resultado);
        $respuesta[] = "led{$id}_" . ($fila['estado'] ? 'encendido' : 'apagado');
    }
    
    echo implode(",", $respuesta);
    exit;
}

// Alternar estado individual (para 4 LEDs)
if (isset($_POST['alternar_led'])) {
    $id = $_POST['alternar_led'];
    mysqli_query($conexion, "UPDATE estado_leds SET estado = 1 - estado WHERE id = '$id';");
    
    $resultado = mysqli_query($conexion, "SELECT estado FROM estado_leds WHERE id = '$id';");
    $fila = mysqli_fetch_assoc($resultado);
    echo "led{$id}_" . ($fila['estado'] ? 'encendido' : 'apagado');
    exit;
}
?>