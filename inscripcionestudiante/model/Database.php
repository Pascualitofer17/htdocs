<?php
// model/Database.php

class Database {
    private $host = "localhost";
    private $db_name = "inscripcion_estudiantes"; // Asegúrate de que este nombre coincide con el de tu base de datos
    private $username = "root"; // Ajusta según tu configuración
    private $password = "";     // Ajusta según tu configuración
    public $conn;
    //$bd = new PDO("mysql:host=localhost;dbname=pascuali_eispdmt","pascuali_tofer","@1pascualitofer");
    public function getConnection() {
        // Crear una conexión utilizando MySQLi
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
        return $this->conn;
    }
}
