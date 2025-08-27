<?php
$servidor = "mysql.webcindario.com";
$usuario_bd = "iotpascual";
$contrasena_bd = "aWE8LvilL";
$nombre_bd = "iotpascual";

$conexion = mysqli_connect($servidor, $usuario_bd, $contrasena_bd, $nombre_bd);

if (!$conexion) {
    die("Error conexión: " . mysqli_connect_error());
}

if (isset($_POST['alternar_led'])) {
    $id = $_POST['id_led'];
    mysqli_query($conexion, "UPDATE estado_leds SET estado = 1 - estado WHERE id = '$id';");
}

// Obtener estados de los 4 LEDs
$led1 = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT estado FROM estado_leds WHERE id = 1;"));
$led2 = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT estado FROM estado_leds WHERE id = 2;"));
$led3 = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT estado FROM estado_leds WHERE id = 3;"));
$led4 = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT estado FROM estado_leds WHERE id = 4;"));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control 4 LEDs</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.0/jquery.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .contenedor-principal {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
        }

        h1.titulo {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .grupo-leds {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 10px;
        }

        .led-box {
            text-align: center;
            padding: 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            background: #fafafa;
        }

        .imagen-led {
            width: 100%;
            max-width: 150px;
            margin: 10px 0;
            transition: transform 0.3s;
        }

        .boton-control {
            background: #2bbaff;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            margin: 5px 0;
        }

        .estado-texto {
            font-size: 1.1rem;
            margin: 10px 0;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .grupo-leds {
                grid-template-columns: 1fr 1fr;
            }
            
            .led-box {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="contenedor-principal">
        <h1 class="titulo">Control de 4 LEDs IoT</h1>
        
        <div class="grupo-leds">
            <!-- LED 1 -->
            <div class="led-box">
                <h2>LED 1</h2>
                <div class="estado-texto">
                    <?= $led1['estado'] ? '🟢 ENCENDIDO' : '🔴 APAGADO' ?>
                </div>
                <img src="<?= $led1['estado'] ? 'led_on.png' : 'led_off.png' ?>" class="imagen-led">
                <form method="post">
                    <input type="hidden" name="id_led" value="1">
                    <button type="submit" name="alternar_led" class="boton-control">
                        ALTERNAR LED 1
                    </button>
                </form>
            </div>

            <!-- LED 2 -->
            <div class="led-box">
                <h2>LED 2</h2>
                <div class="estado-texto">
                    <?= $led2['estado'] ? '🟢 ENCENDIDO' : '🔴 APAGADO' ?>
                </div>
                <img src="<?= $led2['estado'] ? 'led_on.png' : 'led_off.png' ?>" class="imagen-led">
                <form method="post">
                    <input type="hidden" name="id_led" value="2">
                    <button type="submit" name="alternar_led" class="boton-control">
                        ALTERNAR LED 2
                    </button>
                </form>
            </div>

            <!-- LED 3 -->
            <div class="led-box">
                <h2>LED 3</h2>
                <div class="estado-texto">
                    <?= $led3['estado'] ? '🟢 ENCENDIDO' : '🔴 APAGADO' ?>
                </div>
                <img src="<?= $led3['estado'] ? 'led_on.png' : 'led_off.png' ?>" class="imagen-led">
                <form method="post">
                    <input type="hidden" name="id_led" value="3">
                    <button type="submit" name="alternar_led" class="boton-control">
                        ALTERNAR LED 3
                    </button>
                </form>
            </div>

            <!-- LED 4 -->
            <div class="led-box">
                <h2>LED 4</h2>
                <div class="estado-texto">
                    <?= $led4['estado'] ? '🟢 ENCENDIDO' : '🔴 APAGADO' ?>
                </div>
                <img src="<?= $led4['estado'] ? 'led_on.png' : 'led_off.png' ?>" class="imagen-led">
                <form method="post">
                    <input type="hidden" name="id_led" value="4">
                    <button type="submit" name="alternar_led" class="boton-control">
                        ALTERNAR LED 4
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-recarga mejorada para 4 LEDs
        $(document).ready(function(){
            setInterval(function(){
                $('.contenedor-principal').load('index.php .contenedor-principal > *');
            }, 1000);
        });
    </script>
</body>
</html>