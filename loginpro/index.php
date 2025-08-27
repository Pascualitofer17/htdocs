<?php
require_once 'vendor/autoload.php'; // Cargar la biblioteca de Google OAuth
require_once 'config.php'; // Conexión a la base de datos

session_start();

// Configuración de Google OAuth
$client = new Google_Client();
$client->setClientId('TU_CLIENT_ID');
$client->setClientSecret('TU_CLIENT_SECRET');
$client->setRedirectUri('http://localhost/google-callback.php');
$client->addScope('email');
$client->addScope('profile');

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
}

if (isset($_SESSION['access_token'])) {
    $client->setAccessToken($_SESSION['access_token']);
    $oauth = new Google_Service_Oauth2($client);
    $user = $oauth->userinfo->get();
    echo "<h3>Bienvenido, " . $user->name . "</h3>";
    echo "<img src='" . $user->picture . "' alt='Foto de perfil'/>";
    echo "<p><a href='?logout=true'>Cerrar sesión</a></p>";
} else {
    $loginUrl = $client->createAuthUrl();
    echo "<a href='" . $loginUrl . "'>Iniciar sesión con Google</a>";
}
?>
