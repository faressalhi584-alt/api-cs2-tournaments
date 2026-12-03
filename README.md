# api-cs2-tournaments

## Description

API REST pour organiser des tournois d'esport, avec un intérêt particulier pour Counter-Strike 2.
Les organisateurs peuvent publier des tournois, définir une cagnotte et une limite d'équipes,
choisir le jeu et associer des régions. Les lectures sont publiques ; les écritures sont réservées
aux organisateurs connectés, et seul le propriétaire peut modifier ou supprimer son tournoi.

## Les quatre rôles

| Rôle | Modèle | Relations |
|---|---|---|
| Propriétaire | `User` | Un organisateur possède plusieurs tournois. |
| Ressource principale | `Tournament` | Appartient à un organisateur et à un jeu ; possède plusieurs régions. |
| Ressource parente | `Game` | Un jeu possède plusieurs tournois et un slug unique. |
| Étiquette | `Region` | Une région est associée à plusieurs tournois via une table pivot. |

Un tournoi contient un titre, une description, une cagnotte, un nombre maximal d'équipes, une date limite d'inscription, une date de début et un indicateur en ligne/hors ligne.

## Installation

Prérequis : PHP 8.3+, Composer 2 et Git. L'application utilise SQLite et ne nécessite pas Node.js.

### Bash

```bash
git clone https://github.com/faressalhi584-alt/api-cs2-tournaments.git
cd api-cs2-tournaments
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

### PowerShell

```powershell
git clone https://github.com/faressalhi584-alt/api-cs2-tournaments.git
cd api-cs2-tournaments
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

Le site est disponible à `http://localhost:8000` et l'API à `http://localhost:8000/api`.
Si Artisan demande de créer `database/database.sqlite`, confirmez.

## Interface web

La page d'accueil propose une interface responsive pour parcourir les tournois, chercher par nom ou région,
et filtrer par jeu. Elle charge ses données depuis les endpoints publics de l'API ; aucune étape de compilation
JavaScript ni installation de Node.js n'est nécessaire.

## Comptes de test

Les deux comptes seedés utilisent le mot de passe `password` :

| Nom | E-mail |
|---|---|
| Fares Salhi | `fares@example.test` |
| Tournament Organizer | `organizer@example.test` |

## Endpoints

Toutes les réponses d'erreur sont en JSON. Les listes de tournois sont paginées et renvoient `data`, `links` et `meta`.
Le paramètre `game` filtre par slug exact (`?game=counter-strike-2`), et `per_page` accepte une valeur de 1 à 50.

| Méthode | URI | Authentification | Résultat principal |
|---|---|---|---|
| POST | `/api/login` | Publique | Connexion et émission d'un jeton |
| POST | `/api/logout` | Bearer | Révocation du jeton courant (204) |
| GET | `/api/tournaments` | Publique | Liste paginée, filtre `game` |
| GET | `/api/tournaments/{id}` | Publique | Détail d'un tournoi |
| POST | `/api/tournaments` | Bearer | Création au nom de l'utilisateur connecté (201) |
| PUT | `/api/tournaments/{id}` | Bearer + propriétaire | Modification |
| DELETE | `/api/tournaments/{id}` | Bearer + propriétaire | Suppression (204) |
| GET | `/api/games` | Publique | Liste des jeux avec `tournaments_count` |
| GET | `/api/games/{id}` | Publique | Détail d'un jeu avec `tournaments_count` |

Les champs requis pour créer ou modifier un tournoi sont `title`, `description`, `game_id`, `prize_pool`,
`max_teams`, `registration_deadline`, `starts_at` et `is_online`. `region_ids` est un tableau facultatif
d'identifiants de régions ; lors de la création, les régions sont synchronisées avec le tournoi.

## Authentification par jeton

Envoyez `POST /api/login` avec un e-mail et un mot de passe seedés. La réponse contient un jeton Bearer.
Pour les routes protégées, envoyez l'en-tête `Authorization: Bearer <token>` et
`Accept: application/json`. `POST /api/logout` révoque le jeton utilisé pour cette requête.

## Codes d'erreur

| Code | Signification |
|---|---|
| 401 | Jeton absent, invalide ou révoqué |
| 403 | L'utilisateur connecté n'est pas propriétaire du tournoi |
| 404 | Tournoi ou jeu introuvable |
| 422 | Identifiants, filtre ou données de tournoi invalides |

## Exemple curl.exe

```powershell
curl.exe -X POST http://localhost:8000/api/tournaments `
  -H "Accept: application/json" `
  -H "Content-Type: application/json" `
  -H "Authorization: Bearer VOTRE_JETON" `
  -d "{\"title\":\"CS2 Community Cup\",\"description\":\"Tournoi régional en ligne.\",\"game_id\":1,\"prize_pool\":1500,\"max_teams\":16,\"registration_deadline\":\"2027-01-01\",\"starts_at\":\"2027-01-15\",\"is_online\":true,\"region_ids\":[1,2]}"
```

Remplacez `VOTRE_JETON` par le jeton reçu à la connexion. Les exemples d'identifiants `game_id` et `region_ids`
correspondent aux données créées par le seeder.

## Collection Postman

Importer `docs/postman/api-cs2-tournaments.postman_collection.json`. La collection utilise `base_url` et `token` ;
sa requête Login enregistre le jeton automatiquement. Elle contient les lectures, le filtre par jeu, les opérations
sur les tournois et la déconnexion. Les variables de jeton exportées restent vides.

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

Un organisateur est responsable des informations qu'il publie pour son tournoi. La Policy empêche un autre compte
de modifier la cagnotte, les dates ou les règles d'inscription, ou de supprimer ce tournoi. Les routes de création
attribuent toujours le propriétaire à l'utilisateur authentifié, et non à un identifiant fourni dans le JSON.

### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Le filtre `?game=counter-strike-2` permet à un joueur de trouver les tournois du jeu auquel il joue sans parcourir
ceux de Valorant ou Dota 2. Le code compare le slug exact du jeu afin que le résultat ne mélange pas les titres.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

La liste paginée affiche pour chaque tournoi le jeu, les régions et le nom de l'organisateur. Sans chargement anticipé,
chaque ligne pourrait déclencher des requêtes supplémentaires. Le contrôleur charge ces relations avec `with()` avant
la pagination ; `preventLazyLoading` fait apparaître une erreur en développement si une relation oubliée est lue.
