<?php

class Ruta {

    /**
     * Método estático que retorna la URL base del proyecto de forma dinámica.
     * Esto permite que el sistema funcione en localhost, en subcarpetas o en un hosting
     * sin necesidad de cambiar el código.
     *
     * @return string La URL raíz del proyecto, ej: "http://localhost/universidad/"
     */
    public static function ctrRuta() {
        
        // Determina si el protocolo es HTTP o HTTPS
        $protocolo = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://';

        // Obtiene el nombre del host (ej: "localhost" o "www.misitio.com")
        $host = $_SERVER['HTTP_HOST'];

        // Obtiene el directorio donde se encuentra el script 'index.php'
        // str_replace se usa para asegurar compatibilidad con servidores Windows (que usan \ en lugar de /)
        $directorio_script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

        // Si el proyecto está en la raíz del dominio, el directorio será '/'.
        // En ese caso, lo dejamos vacío para no tener una URL como "http://misitio.com//inicio".
        $ruta_base = ($directorio_script == '/') ? '' : $directorio_script;

        // Se construye y retorna la URL completa, asegurando que termine con un solo '/'
        return $protocolo . $host . $ruta_base . '/';
    }
}