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

$pdo_options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Habilita el reporte de errores como excepciones.
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Establece el modo de obtención de resultados a un array asociativo.
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva la emulación de consultas preparadas para mayor seguridad.
];

try {
    // 1. Conectar a la base de datos usando PDO.
    $pdo = new PDO($dsn, $user, $pass, $pdo_options);
    echo "Conexión a la base de datos '" . $dbname . "' exitosa.<br>";


    // =================================================================================
    // EXPLICACIÓN DE LAS OPCIONES DE COSTO PARA ARGON2ID ("LA COSA CON CHUVIS")
    // =================================================================================
    
    // Imagina que crear una contraseña segura es como forjar una llave única y compleja.
    // Estas opciones son los parámetros que le das al herrero (el algoritmo).
    
    $options = [

        /*
         * OPCIÓN 1: 'memory_cost' (Costo de Memoria)
         *---------------------------------------------------------------------------------
         * Analogía:   Piensa en esto como el TAMAÑO DEL TALLER del herrero. Un taller más
         * grande (más memoria) permite usar herramientas más complejas, haciendo
         * la llave mucho más difícil de copiar para un ladrón que solo tiene
         * un taller pequeño.
         * Explicación: Es la cantidad de RAM (en KiB) que usará el algoritmo. 
         * '1 << 17' es una forma corta de decir 2^17, que es 131,072 KiB o 128 MB.
         * Rango:      El valor por defecto es 65,536 (64 MB). Un buen rango para servidores web
         * es entre 65,536 (1 << 16) y 524,288 (1 << 19 o 512 MB).
         * ¡OJO! No le pongas un valor muy alto o podrías agotar la RAM de tu servidor.
         */
        'memory_cost' => 1 << 20,

        /*
         * OPCIÓN 2: 'time_cost' (Costo de Tiempo o "Iteraciones")
         *---------------------------------------------------------------------------------
         * Analogía:   Este es el NÚMERO DE VECES que el herrero martilla y dobla el metal.
         * Cada pasada (iteración) hace la llave más fuerte y única. Más pasadas
         * significa más seguridad, pero también toma más tiempo.
         * Explicación: Es el número de iteraciones que el algoritmo realiza. Afecta directamente
         * el tiempo de procesamiento.
         * Rango:      El valor por defecto es 4. Un rango seguro y común es entre 3 y 10.
         * Aumentar de 4 a 5 ya representa un 25% más de trabajo, así que ajústalo
         * con cuidado. Para la mayoría de los sitios, 4 o 5 está excelente.
         */
        'time_cost'   => 10,

        /*
         * OPCIÓN 3: 'threads' (Hilos o Paralelismo)
         *---------------------------------------------------------------------------------
         * Analogía:   Son los AYUDANTES que tiene el herrero. Si tienes una CPU con varios
         * núcleos, puedes poner a más ayudantes (hilos) a trabajar en paralelo
         * para acelerar la forja de la llave.
         * Explicación: Es el número de hilos de CPU que se usarán.
         * Rango:      El valor por defecto es 2. Generalmente, lo igualas al número de núcleos
         * de tu CPU. Sin embargo, en un servidor web que atiende a muchos usuarios,
         * es mejor mantenerlo bajo (1 o 2) para no acaparar toda la CPU con un
         * solo inicio de sesión.
         */
        'threads'     => 2,
    ];

    echo "Generando hash de contraseña con costo aumentado...<br>";
    $passwordHash = password_hash($passwordPlano, PASSWORD_ARGON2ID, $options);
    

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
    echo "<b>¡Éxito!</b> El usuario administrador ha sido insertado con una contraseña de alta seguridad.";

} catch (PDOException $e) {
    // 7. Si algo sale mal, capturar el error y mostrar un mensaje descriptivo.
    if ($e->getCode() == 23000) { // Código de error SQL para violación de integridad (como UNIQUE).
        die("<b>Error:</b> El usuario '<b>" . $usuario . "</b>' ya existe en la base de datos.");
    } else {
        die("<b>Error de base de datos:</b> No se pudo insertar el usuario. Detalles: " . $e->getMessage());
    }
}
?>