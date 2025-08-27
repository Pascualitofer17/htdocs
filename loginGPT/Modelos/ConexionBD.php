<?php

class ConexionBD {

    // Parámetros de conexión
    private static $host = 'localhost';
    private static $dbname = 'sistema_login';
    private static $username = 'root';
    private static $password = '';
    private static $conn;

    // Método para obtener la conexión
    public static function conectar() {
        if (!isset(self::$conn)) {
            try {
                // Crear una nueva conexión PDO
                self::$conn = new PDO("mysql:host=" . self::$host . ";dbname=" . self::$dbname, self::$username, self::$password);
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$conn->exec("set names utf8"); // Configurar el charset a UTF-8
            } catch (PDOException $e) {
                // Manejar la excepción en caso de error
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$conn;
    }
}
