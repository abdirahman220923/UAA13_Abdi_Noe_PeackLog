<?php
    /*
     * Pages publiques générales : accueil et futures pages annexes.
     * Pour ajouter une page, prévoir un elseif avec son URL, son titre et sa vue.
     * $template contient toujours un chemin choisi ici, jamais un chemin envoyé par le visiteur.
     */
    // Une page de compte ou d'activités déjà affichée ne doit pas être remplacée par une 404.
    if (isset($template)) {
        return;
    }
    // Ne garde que le chemin : /home?exemple=1 doit être reconnu comme /home.
    $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    require_once("Models/pageModel.php");

    // Ces différentes adresses affichent toutes la même page d'accueil.
    if ($uri === "/" || $uri === "/index.php" || $uri === "/accueil" || $uri === "/home") {
        $title = "Accueil";
        $template = "Views/Pages/pageAccueil.php";
    } else {
        // Le code HTTP indique une vraie page introuvable, en plus du message affiché.
        http_response_code(404);
        $title = "Page introuvable";
        $template = "Views/Errors/http.php";
    }

    if (isset($template)) {
        // base.php assemble le header, la vue sélectionnée et le footer.
        require_once("Views/base.php");
    }
