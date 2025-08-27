<?php

class ControladorPlantilla {

    /**
     * Método público que actúa como el punto de entrada para renderizar la vista principal.
     * Simplemente incluye el archivo de la plantilla principal.
     */
    public function ctrTraerPlantilla() {
        
        // El 'include' trae el código del archivo especificado y lo ejecuta aquí.
        // Este será el esqueleto HTML de todo nuestro sitio.
        include "vistas/plantilla.php";
    }
}