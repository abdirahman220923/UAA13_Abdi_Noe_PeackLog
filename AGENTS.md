# Consignes permanentes du projet RoadCoach

## Architecture prioritaire

La structure des fichiers est un élément essentiel du TFE. Avant de développer les fonctionnalités, maintenir une architecture MVC claire, cohérente, détaillée et facile à expliquer lors de la défense.

## Nouveau départ obligatoire

RoadCoach doit être recommencé entièrement de zéro. Le brouillon actuellement présent dans le dossier ne constitue pas une base de code à modifier, nettoyer, migrer ou compléter.

Le brouillon peut uniquement servir de référence fonctionnelle pour comprendre les idées déjà explorées. Ne pas copier son code dans la nouvelle application. Concevoir chaque partie proprement dès le départ, avec une architecture validée, des responsabilités bien séparées, des conventions cohérentes et du code maintenable.

Le projet de référence de l'utilisateur se trouve dans :

`C:\Programmation\5TTI\Projet web\Project`

RoadCoach doit reprendre explicitement l'organisation générale de cette référence :

- `Config/` pour la configuration et la connexion à la base de données ;
- `Controllers/` pour le traitement des requêtes et la coordination ;
- `Models/` pour l'accès aux données et la logique liée aux entités ;
- `Views/` pour l'affichage, organisé par fonctionnalité ;
- `Views/Components/` pour les composants partagés comme le header et le footer ;
- `Assets/CSS/` pour les feuilles de style ;
- `Assets/JS/` pour le JavaScript ;
- un emplacement clair pour les images et autres ressources publiques ;
- un point d'entrée central `index.php`.

Cette référence concerne surtout la structure de fichiers et la lisibilité du MVC. Le nouveau projet doit conserver cette organisation reconnaissable tout en améliorant la qualité du code, la sécurité, le routage, les responsabilités de chaque couche et les conventions de nommage.

Ne pas commencer une réorganisation importante ou choisir une autre architecture sans en discuter avec l'utilisateur.

## Style de code PeackLog

Pour tout ajout ou changement en PHP et en HTML, reprendre le style de la dernière simplification de PeackLog, au niveau du projet `Project` indiqué plus haut.

- PHP : utiliser des `if / elseif / else` classiques, une instruction par ligne et des noms de variables explicites. Garder les inclusions dans `index.php`, les traitements dans les contrôleurs, les requêtes PDO dans les modèles et l'assemblage des vues dans `Views/base.php`.
- HTML : écrire les champs fixes directement avec leurs labels. Réserver les boucles aux listes dont le contenu varie, comme les sports et les activités. Garder une indentation lisible et des blocs bien séparés.
- Conserver les protections de base et les transactions utiles, avec une écriture simple à comprendre et à expliquer à deux.
- Les commentaires, le CSS et le JavaScript peuvent suivre le style le plus adapté à chaque besoin. Commenter les blocs importants avec des mots simples quand cela aide à reprendre le projet.
