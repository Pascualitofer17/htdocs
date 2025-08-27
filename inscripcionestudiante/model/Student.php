<?php
// model/Student.php

class Student {
    // Propiedades del estudiante
    public $apellido_paterno;
    public $apellido_materno;
    public $nombres;
    public $whatsapp;
    public $carrera;
    public $fecha_nacimiento;
    public $genero;
    public $cedula_identidad;
    public $telefono_movil;
    public $correo_electronico;
    public $persona_contacto;
    public $telefono_contacto;
    public $aceptacion_terminos;
    public $autorizacion_datos;

    private $conn;
    private $table_name = "students";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET
                    apellido_paterno = ?,
                    apellido_materno = ?,
                    nombres = ?,
                    whatsapp = ?,
                    carrera = ?,
                    fecha_nacimiento = ?,
                    genero = ?,
                    cedula_identidad = ?,
                    telefono_movil = ?,
                    correo_electronico = ?,
                    persona_contacto = ?,
                    telefono_contacto = ?,
                    aceptacion_terminos = ?,
                    autorizacion_datos = ?";

        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            die("Error en la preparación: " . $this->conn->error);
        }

        $stmt->bind_param(
            "ssssssssssssii",
            $this->apellido_paterno,
            $this->apellido_materno,
            $this->nombres,
            $this->whatsapp,
            $this->carrera,
            $this->fecha_nacimiento,
            $this->genero,
            $this->cedula_identidad,
            $this->telefono_movil,
            $this->correo_electronico,
            $this->persona_contacto,
            $this->telefono_contacto,
            $this->aceptacion_terminos,
            $this->autorizacion_datos
        );

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
