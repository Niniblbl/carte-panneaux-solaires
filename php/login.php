<?php
// Charge la configuration locale (identifiants de la base, mot de passe admin).
// php/config.php n'est jamais versionné : copie php/config.example.php et remplis-le.
$config = __DIR__ . '/config.php';
if (!file_exists($config)) {
    http_response_code(500);
    exit('Configuration manquante : copie php/config.example.php en php/config.php.');
}
require_once $config;
