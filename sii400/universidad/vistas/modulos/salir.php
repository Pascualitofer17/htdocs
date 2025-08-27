<?php

// Cabeceras para evitar que el navegador guarde la página en caché.
// Esto es importante para que el usuario no pueda volver con el botón "Atrás" después de cerrar sesión.
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Fecha en el pasado

// Elimina todas las variables de sesión.
session_unset();

// Destruye la sesión.
session_destroy();

// Redirige al usuario a la página raíz (que mostrará el login).
// Usar una ruta relativa './' es más portable.
header('Location: ./');

// Asegurarse de que el script se detenga después de la redirección.
exit;