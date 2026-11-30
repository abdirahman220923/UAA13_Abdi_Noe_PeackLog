<?php
/*
 * Connexion unique de cette requête à MySQL, disponible dans la variable $pdo.
 * Les modèles reçoivent cette connexion en paramètre ; ils n'en créent pas d'autre.
 * Les identifiants ci-dessous doivent correspondre à votre serveur MySQL local.
 */
// Renseigner les identifiants de ta connexion MySQL Workbench.
$host = "10.10.98.155";
$port = "3306";
$database = "PeackLog";
$user = "Noe";
$password = "root";

// charset=utf8mb4 conserve correctement les accents et les caractères Unicode.
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;port=$port;charset=utf8mb4", $user, $password, [
        // Une erreur SQL déclenche une exception que le modèle ou le contrôleur peut traiter.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Par défaut, une ligne est un objet : par exemple $user->first_name.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        // MySQL prépare réellement les requêtes ; les valeurs sont transmises séparément.
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    // Les horodatages SQL sont en UTC ; les dates locales du profil sont gérées à part.
    $pdo->exec("SET time_zone = '+00:00'");
} catch (PDOException $e) {
    // Le détail technique va dans les journaux PHP, pas dans la page affichée au visiteur.
    error_log($e->getMessage());
    http_response_code(500);
    exit("La connexion a la base de donnees a echoue. Verifie Config/dataBaseconnection.php.");
}
