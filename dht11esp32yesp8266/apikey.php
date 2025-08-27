<?php
// Generar API key (32 caracteres hexadecimales)
$apiKey = bin2hex(random_bytes(16));
echo "Tu API KEY: " . $apiKey; // Ej: 7d3f8a1c5b9e02f4a6d7c0b893e5a1f2
?>