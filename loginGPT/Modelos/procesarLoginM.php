<?php

require_once "ConexionBD.php"; // Incluir el modelo de conexión

class ModeloLogin {

    public static function VerificarLogin($datosC) {
        try {
            // Obtener la conexión a la base de datos
            $conn = ConexionBD::conectar();

            // Preparar la consulta con PDO
            $stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE username = :username");
            $stmt->bindParam(":username", $datosC['username'], PDO::PARAM_STR);
            $stmt->execute();

            // Obtener el resultado
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($resultado && password_verify($datosC['password'], $resultado['password'])) {
                return ['success' => true, 'user_id' => $resultado['id']];
            } else {
                return ['success' => false];
            }

        } catch (PDOException $e) {
            // Manejar errores de la base de datos
            die("Error al verificar el login: " . $e->getMessage());
        }
    }
}
