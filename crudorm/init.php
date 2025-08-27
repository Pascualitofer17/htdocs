<?php
// C:\xampp\htdocs\crudorm\init.php
require_once 'Producto.php';

// Crear tabla si no existe
Producto::init();
echo "Tabla inicializada correctamente!";