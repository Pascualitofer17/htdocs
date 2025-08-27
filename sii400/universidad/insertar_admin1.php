<?php

// --- Configuración de la Conexión a la Base de Datos ---
$host = 'localhost'; // Generalmente es 'localhost' en entornos locales.
$dbname = 'universidad'; // El nombre de la base de datos que creamos.
$user = 'root';      // Usuario por defecto de XAMPP/WAMP.
$pass = '';          // Contraseña por defecto de XAMPP/WAMP (vacía).
$charset = 'utf8mb4';

// --- Datos del Administrador a Insertar ---
$nombre = "Administrador Principal";
$usuario = "admin";
$passwordPlano = "admin123"; // Contraseña que será encriptada.
$rol = "Administrador";

// --- Proceso de Inserción ---

// DSN (Data Source Name) para la conexión PDO.
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Habilita el reporte de errores como excepciones.
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Establece el modo de obtención de resultados a un array asociativo.
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva la emulación de consultas preparadas para mayor seguridad.
];

try {
    // 1. Conectar a la base de datos usando PDO.
    $pdo = new PDO($dsn, $user, $pass, $options);

    echo "Conexión a la base de datos '" . $dbname . "' exitosa.<br>";

    // 2. Encriptar la contraseña de forma segura.
    // password_hash() crea un hash seguro y diferente cada vez.
    $passwordHash = password_hash($passwordPlano, PASSWORD_ARGON2ID);

    // 3. Preparar la consulta SQL para evitar inyección SQL.
    $sql = "INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (:nombre, :usuario, :password, :rol)";
    $stmt = $pdo->prepare($sql);

    // 4. Vincular los datos a los parámetros de la consulta.
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt->bindParam(':password', $passwordHash, PDO::PARAM_STR);
    $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);

    // 5. Ejecutar la consulta.
    $stmt->execute();

    // 6. Mostrar mensaje de éxito.
    echo "<b>¡Éxito!</b> El usuario administrador ha sido insertado correctamente en la base de datos.";

} catch (PDOException $e) {
    // 7. Si algo sale mal, capturar el error y mostrar un mensaje descriptivo.
    // Verificamos si el error es por un usuario duplicado.
    if ($e->getCode() == 23000) { // Código de error SQL para violación de integridad (como UNIQUE).
        die("<b>Error:</b> El usuario '<b>" . $usuario . "</b>' ya existe en la base de datos.");
    } else {
        die("<b>Error de base de datos:</b> No se pudo insertar el usuario. Detalles: " . $e->getMessage());
    }
}
?>