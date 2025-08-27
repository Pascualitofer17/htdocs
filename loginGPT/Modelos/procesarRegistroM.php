<?php
require_once "ConexionBD.php"; // Incluir el modelo de conexión

class ModeloRegistro {

    // Verificar si el usuario ya existe
    public static function UsuarioExisteM($username) {
        try {
            $conn = ConexionBD::conectar();

            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = :username");
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->rowCount() > 0;

        } catch (PDOException $e) {
            die("Error al verificar usuario: " . $e->getMessage());
        }
    }

    // Registrar el usuario si no existe
    public static function RegistrarUsuarioM($datosC) {
        try {
            $conn = ConexionBD::conectar();

            $stmt = $conn->prepare("INSERT INTO usuarios (username, password, nombre, apellidos, colegio, celular, carrera) VALUES (:username, :password, :nombre, :apellidos, :colegio, :celular, :carrera)");
            $stmt->bindParam(":username", $datosC['username'], PDO::PARAM_STR);
            $stmt->bindParam(":password", $datosC['password'], PDO::PARAM_STR);
            $stmt->bindParam(":nombre", $datosC['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(":apellidos", $datosC['apellidos'], PDO::PARAM_STR);
            $stmt->bindParam(":colegio", $datosC['colegio'], PDO::PARAM_STR);
            $stmt->bindParam(":celular", $datosC['celular'], PDO::PARAM_STR);
            $stmt->bindParam(":carrera", $datosC['carrera'], PDO::PARAM_STR);

            return $stmt->execute() ? "success" : "error";

        } catch (PDOException $e) {
            die("Error al registrar usuario: " . $e->getMessage());
        }
    }

    // Obtener todos los usuarios
    public static function ObtenerUsuariosM() {
        try {
            $conn = ConexionBD::conectar();
            $stmt = $conn->prepare("SELECT id, username, nombre, apellidos, colegio, celular, carrera FROM usuarios");
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Error al obtener usuarios: " . $e->getMessage());
        }
    }

    // Actualizar un usuario
    public static function ActualizarUsuarioM($datosC) {
        try {
            $conn = ConexionBD::conectar();

            $sql = "UPDATE usuarios SET username = :username, nombre = :nombre, apellidos = :apellidos, colegio = :colegio, celular = :celular, carrera = :carrera";
            if (!empty($datosC['password'])) {
                $sql .= ", password = :password";
            }
            $sql .= " WHERE id = :id";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(":username", $datosC['username'], PDO::PARAM_STR);
            $stmt->bindParam(":nombre", $datosC['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(":apellidos", $datosC['apellidos'], PDO::PARAM_STR);
            $stmt->bindParam(":colegio", $datosC['colegio'], PDO::PARAM_STR);
            $stmt->bindParam(":celular", $datosC['celular'], PDO::PARAM_STR);
            $stmt->bindParam(":carrera", $datosC['carrera'], PDO::PARAM_STR);
            if (!empty($datosC['password'])) {
                $stmt->bindParam(":password", $datosC['password'], PDO::PARAM_STR);
            }
            $stmt->bindParam(":id", $datosC['id'], PDO::PARAM_INT);

            return $stmt->execute() ? "success" : "error";

        } catch (PDOException $e) {
            die("Error al actualizar usuario: " . $e->getMessage());
        }
    }

    // Eliminar un usuario
    public static function EliminarUsuarioM($id) {
        try {
            $conn = ConexionBD::conectar();

            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);

            return $stmt->execute() ? "success" : "error";

        } catch (PDOException $e) {
            die("Error al eliminar usuario: " . $e->getMessage());
        }
    }
}
