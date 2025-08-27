<?php
$host = "sql112.infinityfree.com";
$dbname = "if0_38908050_pascual";
$username = "if0_38908050";
$password = "12345678pascual";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>