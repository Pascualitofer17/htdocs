<?php

// Requerimos el archivo de conexión para poder usar la clase PDO.
require_once "conexion.php";

class ModeloUsuarios {

    /**
     * Muestra un usuario específico de la base de datos.
     *
     * @param string $tabla El nombre de la tabla ('usuarios').
     * @param string $item  La columna por la cual se va a buscar (ej. 'usuario', 'id').
     * @param mixed  $valor El valor que se está buscando en la columna $item.
     * @return mixed Retorna un array con los datos del usuario si lo encuentra, o false si no.
     */
    public static function mdlMostrarUsuarios($tabla, $item, $valor) {
        
        try {
            // Preparamos la consulta SQL para seleccionar todas las columnas (*) de la tabla
            // donde la columna ($item) sea igual a un valor (:item).
            // Usar marcadores de nombre (como :usuario) previene la inyección SQL.
            $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");

            // Vinculamos el valor recibido al marcador de nombre en la consulta.
            // Esto asegura que el valor sea tratado como un dato y no como parte del código SQL.
            $stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);

            // Ejecutamos la consulta.
            $stmt->execute();

            // Usamos fetch() para obtener una única fila como resultado.
            return $stmt->fetch();

        } catch (PDOException $e) {
            // En caso de un error en la base de datos, lo mostramos.
            // En un sistema en producción, esto debería registrarse en un archivo de log.
            die("Error en el modelo al mostrar usuarios: " . $e->getMessage());
        } finally {
            // Cerramos la conexión y el statement para liberar recursos.
            $stmt = null;
        }
    }
}