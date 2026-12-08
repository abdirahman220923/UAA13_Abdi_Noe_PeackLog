# PeackLog 🚴‍♂️💪

**Application web de suivi des sorties à vélo et des entraînements fitness.**

PeackLog est un projet scolaire développé par **Abdirahman et Noé** dans le cadre de l'**UAA13**. Il vise à réunir les activités sportives, leur historique et les indicateurs de progression dans une interface accessible sur ordinateur et mobile.

> Projet en développement. Les fonctionnalités décrites comme prévues constituent les objectifs du projet et ne sont pas toutes utilisables actuellement.

## Sommaire

- [Présentation](#présentation)
- [Fonctionnalités et avancement](#fonctionnalités-et-avancement)
- [Technologies](#technologies)
- [Organisation du projet](#organisation-du-projet)
- [Installation et lancement](#installation-et-lancement)
- [Base de données](#base-de-données)
- [Sécurité](#sécurité)
- [Travail en équipe](#travail-en-équipe)
- [Vérifications](#vérifications)
- [Auteurs et cadre scolaire](#auteurs-et-cadre-scolaire)

## Présentation

L'objectif de PeackLog est de permettre à un sportif de retrouver ses entraînements et de suivre son évolution au même endroit. Le projet associe le suivi des sorties à vélo à celui des séances de fitness et prévoit une présentation des statistiques utiles à la progression.

Les priorités sont une organisation du code compréhensible, une séparation claire des responsabilités et un développement progressif des fonctionnalités.

Le code suit une écriture simple : des conditions `if / else`, une instruction par ligne et des noms de variables explicites. Les champs des formulaires sont écrits directement en HTML. Les boucles servent aux listes qui viennent de la base, comme les sports et les activités. Les commentaires expliquent le rôle des blocs. Les requêtes préparées, le hachage des mots de passe et les transactions restent en place.

## Fonctionnalités et avancement

| Domaine | Objectif | État de la proposition de code initiale |
| --- | --- | --- |
| Accueil | Présenter l'application et son univers sportif | Page initiale présente |
| Architecture | Séparer configuration, contrôleurs, modèles et vues | Structure MVC présente |
| Base de données | Stockage conforme au nouveau MPD français | Requêtes adaptées ; validation MySQL locale à effectuer |
| Comptes | Inscription, connexion et gestion du profil | Codé localement pour UTILISATEUR et PRATIQUER |
| Vélo | Enregistrer et consulter les trajets et performances | Ajout, historique et vitesse moyenne codés localement |
| Fitness | Suivre les séances et l'historique d'entraînement | Prévu |
| Statistiques | Visualiser l'évolution des performances | Prévu |
| Affichage mobile | Adapter l'interface aux différentes tailles d'écran | Premiers styles présents ; validation à poursuivre |
| Partage | Partager les performances entre utilisateurs | Prévu |

La proposition initiale du dossier local a été publiée dans la [pull request #15](https://github.com/abdirahman220923/UAA13_Abdi_Noe_PeackLog/pull/15), depuis la branche `noe/peacklog-update`. Consulter son état sur GitHub pour savoir si ce code a été intégré à `main`. Les sections techniques ci-dessous concernent cette proposition ; un clone de `main` ne contient ces fichiers qu'après leur intégration.

## Technologies

| Technologie | Rôle |
| --- | --- |
| PHP | Traitement des requêtes et génération des pages |
| PDO MySQL | Connexion à la base de données |
| MySQL | Stockage relationnel des données |
| HTML | Structure des pages |
| CSS | Mise en forme et adaptation de l'interface |
| JavaScript | Interactions côté navigateur |
| Git et GitHub | Historique, branches et revue du travail |

Le schéma SQL fourni cible **MySQL 8.4**, avec InnoDB et l'encodage `utf8mb4`. Utiliser PHP 8.1 ou supérieur avec PDO MySQL.

## Organisation du projet

```text
PeackLog/
├── Assets/
│   ├── CSS/index.css
│   └── JS/animation.js
├── Config/
│   ├── dataBaseconnection.php
│   └── Database/
│       ├── 001_schema.sql
│       └── 002_reference_data.sql
├── Controllers/
│   ├── pageController.php
│   ├── userController.php
│   └── activityController.php
├── Models/
│   ├── pageModel.php
│   ├── userModel.php
│   └── activityModel.php
├── Views/
│   ├── Admin/
│   ├── Activities/
│   ├── Components/
│   ├── Errors/
│   ├── Pages/
│   ├── User/
│   └── base.php
├── images/
├── .gitignore
├── AGENTS.md
├── index.php
└── README.md
```

- **Config/** contient la connexion et les scripts de création de la base.
- **Controllers/** traite la requête et choisit la page à afficher.
- **Models/** accueille les accès aux données et les traitements liés aux entités.
- **Views/** contient les pages et les composants communs, notamment le header et le footer.
- **Assets/** regroupe les styles et les scripts du navigateur.
- **images/** accueille les ressources visuelles du projet.
- **index.php** constitue le point d'entrée de l'application.

`index.php` démarre la session et charge la connexion, puis les contrôleurs utilisateur, activités et pages générales dans cet ordre. Chaque contrôleur reconnaît son URL, appelle son modèle et choisit une vue. `Views/base.php` assemble la vue avec les composants partagés. Les dossiers vides peuvent contenir un fichier `.gitkeep` pour être conservés dans Git.

Les adaptations au nouveau MPD sont locales : aucun changement de branche, commit, fusion ou envoi vers GitHub n'a été effectué pour cette évolution.

## Installation et lancement

### 1. Préparer l'environnement

Disposer de Git, de PHP avec les extensions `PDO` et `pdo_mysql`, ainsi que d'un serveur MySQL compatible avec le schéma fourni. MySQL Workbench peut servir à exécuter les scripts et à inspecter les tables.

### 2. Récupérer le dépôt

```bash
git clone https://github.com/abdirahman220923/UAA13_Abdi_Noe_PeackLog.git
cd UAA13_Abdi_Noe_PeackLog
```

Pour examiner la proposition initiale avant son intégration, utiliser la branche correspondante :

```bash
git switch noe/peacklog-update
```

### 3. Préparer la base

Exécuter les scripts décrits dans la section [Base de données](#base-de-données), sur une instance de développement appropriée.

### 4. Configurer la connexion

La version préparée pour GitHub utilise les variables d'environnement du serveur PHP :

| Variable | Usage | Valeur par défaut |
| --- | --- | --- |
| `DB_HOST` | Adresse du serveur MySQL | `127.0.0.1` |
| `DB_PORT` | Port MySQL | `3306` |
| `DB_NAME` | Nom de la base | `PeackLog` |
| `DB_USER` | Utilisateur MySQL | Vide, à renseigner |
| `DB_PASSWORD` | Mot de passe MySQL | Vide, à renseigner si nécessaire |

Définir ces variables dans l'environnement qui lance PHP, puis redémarrer le serveur après modification. Le code actuel ne charge pas automatiquement un fichier `.env` ou `Config/database.local.php` : leur exclusion par Git ne constitue pas un mécanisme de chargement.

### 5. Lancer en développement

Depuis la racine du projet :

```bash
php -S localhost:8000
```

Ouvrir ensuite [http://localhost:8000/index.php](http://localhost:8000/index.php). Cette commande sert au développement local. Pour les adresses comme `/home` ou `/accueil`, le comportement de routage doit être vérifié selon le serveur choisi ; aucun routeur personnalisé n'est fourni.

Avec Visual Studio Code et l'extension PHP Server, il est également possible d'ouvrir `index.php`, puis de choisir **PHP Server: Serve project**. La connexion à MySQL est chargée dès l'entrée dans l'application et doit donc être configurée pour afficher la page.

## Base de données

Les scripts sont à exécuter dans cet ordre :

1. `Config/Database/001_schema.sql` : création de la base, des tables et contraintes du nouveau MPD.
2. `Config/Database/002_reference_data.sql` : sports, indicateurs, autorisations, groupes musculaires et exercices de référence.

Le schéma utilise notamment `UTILISATEUR`, `SPORT`, `PRATIQUER`, `ACTIVITE`, `SORTIE_CYCLISME`, `SEANCE_MUSCULATION`, les exercices et séries, le matériel, les rappels et objectifs. Le code respecte ces noms, y compris les majuscules pour les serveurs sensibles à la casse. Les fichiers SQL modifiés localement ont été conservés sans changement.

Correspondances importantes pour les deux développeurs :

- Identité, mot de passe haché, naissance, poids et taille : `UTILISATEUR`.
- Niveau et fréquence propres à chaque sport : `PRATIQUER`. La fréquence vide devient NULL.
- Le nouveau MPD ne prévoit plus de niveau global, FTP de profil, fréquence au repos ni groupes musculaires du profil. Le formulaire ne tente pas de les enregistrer dans d'anciennes tables.
- Une sortie crée `ACTIVITE` puis `SORTIE_CYCLISME` dans une transaction. Sa durée est en minutes et sa distance en kilomètres, sans conversion vers les anciennes secondes/mètres.
- Le ressenti est sur 5, le RPE sur 10. Les bornes des champs suivent leurs types SQL.
- La vitesse moyenne est calculée en km/h, stockée avec le détail cycliste et recalculée pour l'affichage. Les dates SQL restent UTC ; l'interface utilise Europe/Brussels.
- La sélection des groupes musculaires est prévue par séance de musculation via `TRAVAILLER`, pas dans le profil.

Parcours actuels : `/inscription`, `/connexion` (alias `/connection`), `/deconnexion` en POST, `/profil`, `/profil/modifier`, `/activites` et `/activites/ajouter`. Le profil sportif est complété après la première connexion. Son récapitulatif propose le seul bouton « Modifier mon profil », qui combine ensuite identité et données sportives. Les listes sont filtrées par le compte en session.

La présence d'une table ne signifie pas que la fonctionnalité correspondante est déjà développée dans l'interface.

Le script initial contient un `CREATE DATABASE PeackLog` et vise une installation neuve. Il n'est pas conçu comme une migration à relancer sur une base existante. Vérifier la destination et sauvegarder les données existantes avant toute intervention. Les scripts ne fournissent aucun compte de démonstration et n'ont pas été exécutés pendant la publication initiale du code.

## Sécurité

- Conserver les mots de passe et identifiants dans l'environnement local du serveur.
- Vérifier les fichiers ajoutés avant chaque commit, y compris ceux qui seraient déjà suivis par Git.
- Exclure les configurations privées, les clés et les journaux du dépôt.
- Les modèles utilisent des requêtes préparées PDO pour les valeurs reçues.
- Échapper les données affichées dans les vues avec `htmlspecialchars`.
- Les entrées sont validées, les mots de passe hachés et les formulaires protégés par un jeton de session. Le minimum de mot de passe reste 4 caractères pour la bêta privée demandée. Aucune vérification par e-mail n'est ajoutée.

Ces points constituent des règles de développement ; ils ne représentent pas un audit de sécurité complet de l'application.

## Travail en équipe

Les développements passent par une branche et une pull request vers `main`, afin que le partenaire puisse les relire avant intégration.

```bash
git switch main
git pull --ff-only origin main
git switch -c prenom/description-du-changement
```

Après les modifications :

```bash
git status
git diff
git add chemin/du/fichier
git commit -m "Décrit le changement réalisé"
git push -u origin prenom/description-du-changement
```

Créer ensuite une pull request sur GitHub, décrire les changements et les vérifications effectuées, puis attendre la validation du partenaire. Éviter les pushs forcés et conserver les modifications des autres contributeurs.

## Vérifications

Avant de proposer une modification :

- contrôler la syntaxe des fichiers PHP modifiés avec `php -l chemin/du/fichier.php` ;
- vérifier les pages concernées et leur affichage sur plusieurs tailles d'écran ;
- vérifier les chemins des ressources et les réponses aux URL inconnues ;
- tester la connexion à une base de développement lorsque le changement la concerne ;
- contrôler le contenu du commit et l'absence d'identifiants sensibles.

L'adaptation locale a été contrôlée avec `php -l` et avec des essais isolés : comptes, profil multisport, modification atomique, mot de passe, activités et détails liés, vitesse, limites des champs, protection des formulaires et séparation des utilisateurs. Ces essais utilisent une base SQLite temporaire dérivée du schéma et des références ; ils ne constituent pas une validation complète des types ENUM et du DDL MySQL. La base temporaire est supprimée après les essais.

La connexion MySQL réelle a été tentée mais refusée avec un utilisateur vide. Renseigner `DB_USER` et `DB_PASSWORD` dans l'environnement local qui lance PHP, puis vérifier sur la nouvelle base MySQL. Aucun import, effacement ou changement des données MySQL existantes n'a été effectué pendant cette adaptation.

## Auteurs et cadre scolaire

**Développeurs : Abdirahman et Noé**  
**Projet : UAA13 — PeackLog**  
**Échéance indiquée dans la présentation initiale : 5 juin 2026**

Le périmètre et l'avancement seront mis à jour au fil des développements et des validations communes.
