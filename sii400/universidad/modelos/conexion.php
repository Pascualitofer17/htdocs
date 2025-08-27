<?php

class Conexion {

    /**
     * Método estático para conectarse a la base de datos.
     * Un método estático puede ser llamado sin necesidad de crear un objeto de la clase.
     * Ejemplo de uso: $conexion = Conexion::conectar();
     *
     * @return PDO|null Retorna un objeto PDO en caso de éxito o null si falla.
     */
    public static function conectar() {
        
        $host = 'localhost';
        $dbname = 'universidad';
        $user = 'root';
        $pass = ''; // Contraseña vacía por defecto en XAMPP.

        try {
            // Se crea una nueva instancia de PDO para la conexión.
            // Se especifica el driver (mysql), host y nombre de la BD.
            $link = new PDO(
                "mysql:host={$host};dbname={$dbname}",
                $user,
                $pass
            );

            // Se establece el juego de caracteres a UTF-8 para soportar tildes y caracteres especiales.
            $link->exec("set names utf8");

            // Se configura el modo de error de PDO para que lance excepciones,
            // lo que facilita el manejo de errores.
            $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Si la conexión es exitosa, se retorna el objeto PDO.
            return $link;

        } catch (PDOException $e) {
            // Si ocurre un error durante la conexión, se muestra un mensaje y se termina el script.
            die("Error al conectar con la base de datos: " . $e->getMessage());
        }
    }
}