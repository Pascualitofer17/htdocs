<?php
session_start();

if (isset($_GET['ruta']) && $_GET['ruta'] == 'salir') {
    include "modulos/salir.php";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Universidad</title>
    
    <base href="<?php echo Ruta::ctrRuta(); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

</head>
<body class="hold-transition sidebar-mini">
    
<?php
if (isset($_SESSION["sesion_iniciada"]) && $_SESSION["sesion_iniciada"] == "ok") {

    echo '<div class="wrapper">';

    include "modulos/menu.php";
    include "modulos/encabezado.php";

    if (isset($_GET["ruta"])) {
        $rutasPermitidas = ["inicio", "usuarios"];
        if (in_array($_GET["ruta"], $rutasPermitidas)) {
            include "modulos/" . $_GET["ruta"] . ".php";
        } else {
            include "modulos/error404.php";
        }
    } else {
        include "modulos/inicio.php";
    }

    include "modulos/piedepagina.php";

    echo '</div>';

} else {
    include "modulos/sesion.php";
}
?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>