<?php
    // Point d'entrée MVC : session -> connexion -> contrôleurs -> base.php et vue sélectionnée.
    session_start();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    require_once("Config/dataBaseconnection.php");
    // Traiter les pages personnelles avant la page générale qui décide d'une éventuelle 404.
    require_once("Controllers/userController.php");
    require_once("Controllers/activityController.php");
    require_once("Controllers/pageController.php");
