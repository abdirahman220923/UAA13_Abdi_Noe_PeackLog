<?php
    /*
     * Point d'entrée du site : toutes les pages passent par ce fichier.
     * Parcours MVC : index -> contrôleur -> modèle (SQL) -> vue via base.php.
     * Les contrôleurs sont chargés avant tout affichage pour permettre les redirections.
     */

    // Ouvre la session PHP : elle conserve notamment l'identité du compte connecté.
    session_start();
    // Jeton commun aux formulaires : le contrôleur le compare à celui reçu en POST.
    // Il est créé une seule fois par session, puis renouvelé lors d'une connexion/déconnexion.
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    // Fournit la variable $pdo utilisée par les fonctions des modèles.
    require_once("Config/dataBaseconnection.php");
    // Traite d'abord les pages du compte et du profil ; l'ordre des inclusions est important.
    require_once("Controllers/userController.php");
    // Les pages personnelles d'activités doivent être traitées avant la 404 des pages générales.
    require_once("Controllers/activityController.php");
    // Traite ensuite les pages générales ou affiche une erreur si aucune route ne correspond.
    require_once("Controllers/pageController.php");
