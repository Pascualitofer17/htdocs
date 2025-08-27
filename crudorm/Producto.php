<?php
// C:\xampp\htdocs\crudorm\Producto.php

require_once 'Database.php';

class Producto extends Database {
    public $id;
    public $nombre;
    public $precio;
    public $stock;
    public $fecha_creacion;

    // Crear tabla si no existe
    public static function init() {
        $instance = new self();
        $sql = "IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='Productos' AND xtype='U')
                CREATE TABLE Productos (
                    id INT IDENTITY(1,1) PRIMARY KEY,
                    nombre VARCHAR(100) NOT NULL,
                    precio DECIMAL(10,2) NOT NULL,
                    stock INT NOT NULL,
                    fecha_creacion DATETIME DEFAULT GETDATE()
                )";
        $instance->executeQuery($sql);
    }

    // Guardar (Create/Update)
    public function save() {
        if ($this->id) {
            $sql = "UPDATE Productos SET nombre = ?, precio = ?, stock = ? WHERE id = ?";
            $params = [$this->nombre, $this->precio, $this->stock, $this->id];
        } else {
            $sql = "INSERT INTO Productos (nombre, precio, stock) VALUES (?, ?, ?)";
            $params = [$this->nombre, $this->precio, $this->stock];
        }
        
        $this->executeQuery($sql, $params);
        
        if (!$this->id) {
            $stmt = $this->executeQuery("SELECT SCOPE_IDENTITY() AS id");
            $this->id = $stmt->fetch(PDO::FETCH_OBJ)->id;
        }
        return $this->id;
    }

    // Buscar por ID
    public static function find($id) {
        $instance = new self();
        $sql = "SELECT * FROM Productos WHERE id = ?";
        $stmt = $instance->executeQuery($sql, [$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            $instance->id = $data['id'];
            $instance->nombre = $data['nombre'];
            $instance->precio = $data['precio'];
            $instance->stock = $data['stock'];
            $instance->fecha_creacion = $data['fecha_creacion'];
            return $instance;
        }
        return null;
    }

    // Eliminar
    public function delete() {
        if ($this->id) {
            $sql = "DELETE FROM Productos WHERE id = ?";
            $this->executeQuery($sql, [$this->id]);
            return true;
        }
        return false;
    }

    // Obtener todos
    public static function all() {
        $instance = new self();
        $sql = "SELECT * FROM Productos";
        $stmt = $instance->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Producto');
    }
}