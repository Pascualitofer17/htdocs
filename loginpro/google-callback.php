<?php
require_once 'vendor/autoload.php';
require_once 'config.php';

session_start();

// Configuración de Google OAuth
$client = new Google_Client();
$client->setClientId('TU_CLIENT_ID');
$client->setClientSecret('TU_CLIENT_SECRET');
$client->setRedirectUri('http://localhost/google-callback.php');

if (!isset($_GET['code'])) {
    header('Location: index.php');
    exit();
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
$_SESSION['access_token'] = $token;

$oauth = new Google_Service_Oauth2($client);
$userInfo = $oauth->userinfo->get();

// Verificar si el usuario ya existe en la base de datos
$googleId = $userInfo->id;
$email = $userInfo->email;
$fullName = $userInfo->name;
$picture = $userInfo->picture;

$query = "SELECT * FROM users WHERE google_id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("s", $googleId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Insertar nuevo usuario si no existe
    $query = "INSERT INTO users (google_id, full_name, email, picture) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssss", $googleId, $fullName, $email, $picture);
    $stmt->execute();
}

// Redirigir al index.php
header('Location: index.php');
?>
