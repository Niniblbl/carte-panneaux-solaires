# Carte des installations solaires en France

Application web qui permet d'explorer les installations de panneaux photovoltaïques en France : carte interactive, recherche filtrée, statistiques par année et par région, et une interface d'administration pour gérer les données.

Projet réalisé en binôme à l'ISEN Brest (CIR2, 2025), puis repris en 2026 pour le sécuriser.

## Fonctionnalités

- **Carte interactive** (Leaflet) : les installations s'affichent sur la carte de France, filtrables par année et par département.
- **Recherche** par marque d'onduleur, marque de panneau et département, avec une fiche détaillée pour chaque installation.
- **Statistiques** : nombre d'installations, évolution par année, répartition par région, graphiques.
- **Administration** : ajout, modification et suppression d'installations, avec pagination, réservées à l'administrateur connecté.

## Technologies

| Côté | Outils |
|---|---|
| Front-end | HTML, CSS, JavaScript (fetch, JSON), Leaflet |
| Back-end | PHP 7.4+ (PDO, requêtes préparées), sessions PHP |
| Base de données | MySQL / MariaDB (modèle relationnel : bâtiments, communes, départements, régions, marques et modèles) |
| Serveur | Apache sur une VM Linux |

## Architecture

```
html/       pages publiques : accueil, carte, recherche, détails
js/         logique front : appels à l'API, carte, formulaires, graphiques
css/        styles
php/        API JSON (request.php), connexion à la base, configuration
back/       interface d'administration (connexion, gestion des installations)
database/   export de la base (MySQL, compressé)
images/     logos et icônes
```

Le front-end interroge une API unique, `php/request.php?type=...`, qui renvoie du JSON.

## Sécurité

En 2026, j'ai relu le projet avec un œil cybersécurité et corrigé les points suivants :

| Problème | Correction |
|---|---|
| Identifiants de la base et mot de passe admin écrits dans le code | Configuration déplacée dans `php/config.php`, exclu de Git (modèle fourni : `config.example.php`) |
| Mot de passe admin comparé en clair | Empreinte `password_hash` vérifiée avec `password_verify` |
| Routes d'ajout, de modification et de suppression accessibles sans être connecté | Vérification de la session admin sur chaque route d'écriture (réponse 401 sinon) |
| Suppression possible par simple lien (GET) | Routes d'écriture limitées à POST (réponse 405 sinon) |
| Risque de fixation de session | `session_regenerate_id()` après la connexion |
| Cookie de session lisible en JavaScript et envoyé depuis d'autres sites | Cookie `HttpOnly` et `SameSite=Strict` (protège aussi contre le CSRF) |
| Données de la base insérées telles quelles dans la page (risque de XSS) | Échappement HTML côté client (fonction `esc`), en plus de `htmlspecialchars` côté serveur |
| Erreurs PHP affichées aux visiteurs | Erreurs journalisées, jamais affichées |
| Pagination de l'admin sans borne | Limite bornée et décalage (`OFFSET`) pris en compte |

Toutes les requêtes SQL passent par des requêtes préparées PDO, ce qui protège des injections SQL.

## Installation

1. Installe Apache, PHP (avec l'extension `pdo_mysql`) et MySQL ou MariaDB.
2. Crée la base et importe les données :
   ```bash
   mysql -u root -p -e "CREATE DATABASE panneau_bis CHARACTER SET utf8mb4;"
   gunzip -c database/panneau_bis.sql.gz | mysql -u root -p panneau_bis
   ```
3. Crée un utilisateur MySQL dédié à l'application, avec les seuls droits sur cette base.
4. Copie la configuration et remplis-la :
   ```bash
   cp php/config.example.php php/config.php
   php -r "echo password_hash('ton-mot-de-passe-admin', PASSWORD_DEFAULT), PHP_EOL;"
   ```
   Colle l'empreinte obtenue dans `ADMIN_PASSWORD_HASH`.
5. Place le projet dans le dossier servi par Apache et ouvre `html/index.html`. L'administration se trouve sur `back/back.php`.

## Auteurs

Anita Pessel et Maël, ISEN Brest, CIR2 2025.
