<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor DHT11</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: 0 auto;
        }
        .data-item {
            margin: 15px 0;
        }
        .value {
            color: #1a73e8;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Datos del Sensor</h1>
        <div class="data-item">
            Temperatura: <span class="value" id="temp">--</span> °C
        </div>
        <div class="data-item">
            Humedad: <span class="value" id="hum">--</span> %
        </div>
        <div class="data-item">
            Última lectura: <span id="fecha">--</span>
        </div>
    </div>

    <script>
        function actualizarDatos() {
            fetch('obtenerdato.php')
                .then(response => response.json())
                .then(data => {
                    if (!data.error) {
                        document.getElementById('temp').textContent = data.temperatura;
                        document.getElementById('hum').textContent = data.humedad;
                        document.getElementById('fecha').textContent = data.fecha;
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        setInterval(actualizarDatos, 500);
        actualizarDatos(); // Carga inicial
    </script>
</body>
</html>