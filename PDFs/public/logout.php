<?php
session_start();
session_destroy(); // Destruye todas las sesiones
header("Location: ../index.php"); // Redirige al login
exit();
?>
