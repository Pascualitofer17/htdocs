<?php

/**
 * INDEX - CONTROLADOR FRONTAL
 * * Este es el único archivo que el navegador solicitará directamente.
 * Su responsabilidad es cargar (requerir) todas las clases necesarias
 * (controladores y modelos) y luego iniciar la aplicación llamando
 * al controlador de la plantilla principal.
 */

// --- Carga de Controladores ---
// Se cargan las clases que contienen la lógica de la aplicación.
require_once "controladores/controlador-plantilla.php";
require_once "controladores/controlador-usuarios.php";
require_once "controladores/ruta.php"; // Aunque no se instancie aquí, otros archivos pueden necesitarlo.

// --- Carga de Modelos ---
// Se cargan las clases que interactúan con la base de datos.
require_once "modelos/modelo-usuarios.php";
// El modelo de conexión es requerido por los otros modelos, por lo que no es estrictamente
// necesario cargarlo aquí, pero no causa ningún problema si se hace.
require_once "modelos/conexion.php";


// --- Arranque de la Aplicación ---
// 1. Se crea un nuevo objeto (instancia) a partir de la clase ControladorPlantilla.
$plantilla = new ControladorPlantilla();

// 2. Se ejecuta el método ctrTraerPlantilla() de ese objeto.
// Este método es el que finalmente incluye 'vistas/plantilla.php' y renderiza la página.
$plantilla->ctrTraerPlantilla();