<?php
// Copie ce fichier en php/config.php puis remplace les valeurs.
// php/config.php est ignoré par Git : tes identifiants ne seront jamais publiés.

define('DB_SERVER', 'localhost');    // Serveur MySQL
define('DB_PORT', '3306');           // Port MySQL
define('DB_NAME', 'panneau_bis');    // Nom de la base
define('DB_USER', 'utilisateur');    // Utilisateur MySQL dédié à l'application
define('DB_PASSWORD', 'change-moi'); // Mot de passe MySQL

// Empreinte du mot de passe administrateur (jamais le mot de passe en clair).
// Pour la générer : php -r "echo password_hash('ton-mot-de-passe', PASSWORD_DEFAULT), PHP_EOL;"
define('ADMIN_PASSWORD_HASH', 'colle-ici-l-empreinte-generee');
