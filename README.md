# Touche Pas Au Klaxon

Application de covoiturage interne permettant aux collaborateurs de publier et consulter des trajets entre agences. Le projet utilise PHP 8.2+, une architecture MVC stricte, PDO/MySQL, Bootstrap 5 et Sass.

## Fonctionnalités

- accueil public limité aux trajets futurs avec des places disponibles ;
- authentification des utilisateurs existants et sessions sécurisées ;
- création, modification et suppression de ses propres trajets ;
- coordonnées du conducteur dans une modale Bootstrap pour les utilisateurs connectés ;
- administration en lecture seule des utilisateurs ;
- CRUD des agences et suppression administrative des trajets ;
- validation serveur, requêtes préparées PDO, jetons CSRF et échappement HTML ;
- tests PHPUnit des cinq opérations d’écriture demandées et analyse PHPStan niveau 8.

## Architecture

```text
app/
├── Controllers/       Contrôleurs HTTP et espace Admin
├── Core/              Routeur, PDO, session, CSRF, vue, validation
├── Middleware/        Contrôles d'authentification et de rôle
├── Models/            Accès aux données par requêtes préparées
└── Views/             Layout et vues Bootstrap réutilisables
config/                Configuration application et base de données
database/              schema.sql et seed.sql
docs/                  MCD et MLD
public/                Front controller et ressources publiques
resources/scss/        Thème Bootstrap Sass
routes/                Déclaration centralisée des routes
tests/                 Tests PHPUnit isolés avec SQLite en mémoire
```

Le document [docs/MLD.md](docs/MLD.md) décrit le modèle logique et [docs/MCD.png](docs/MCD.png) fournit le modèle conceptuel illustré.

## Prérequis

- PHP 8.2 ou supérieur avec `pdo_mysql`, `mbstring`, `openssl` et `session` ;
- MySQL 8+ ou MariaDB 10.5+ ;
- Composer 2 ;
- Node.js 20+ et npm, uniquement pour recompiler le thème Sass.

## Installation

```bash
git clone <url-du-depot> touche-pas-au-klaxon
cd touche-pas-au-klaxon
composer install
cp .env.example .env
```

Sous PowerShell, remplacer la dernière commande par `Copy-Item .env.example .env`.

Configurer ensuite `.env` :

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=touche_pas_au_klaxon
DB_USER=root
DB_PASSWORD=votre_mot_de_passe
SESSION_NAME=tpak_session
```

Ne jamais versionner `.env`. En production, utiliser un compte MySQL dédié avec uniquement les droits nécessaires sur cette base et activer HTTPS afin que le cookie de session porte l'attribut `Secure`.

## Création et alimentation de la base

```bash
mysql -u root -p -e "CREATE DATABASE touche_pas_au_klaxon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p touche_pas_au_klaxon < database/schema.sql
mysql -u root -p touche_pas_au_klaxon < database/seed.sql
```

Le seed utilise des dates relatives à la date d'import : les trajets restent donc futurs à chaque nouvel import.

## Lancement local

Le document root doit impérativement être `public/` afin de ne pas exposer `.env`, la configuration ou les sources.

```bash
php -S localhost:8000 -t public server.php
```

Sous Windows, si PHP n'a pas de `php.ini` chargé, utiliser le script fourni. Il active explicitement les extensions nécessaires :

```powershell
.\serve.ps1
```

Ouvrir ensuite `http://localhost:8000`. En Apache, `public/.htaccess` assure le routage. En Nginx, rediriger les requêtes absentes du disque vers `public/index.php`.

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@tpak.fr` | `Admin123!` |
| Utilisateur | `alexandre.martin@email.fr` | `User123!` |

Ces identifiants doivent être remplacés avant une mise en production.

## Sass et palette graphique

Les variables Bootstrap se trouvent en tête de `resources/scss/app.scss`. Palette imposée : `#f1f8fc`, `#0074c7`, `#00497c`, `#384050`, `#cd2c2e`, `#82b864`.

```bash
npm install
npm run build
```

La feuille compilée est écrite dans `public/assets/css/app.css`.

## Tests et qualité

```bash
composer test
composer analyse
composer check
```

Les tests utilisent SQLite en mémoire et ne modifient jamais la base de développement. PHPStan analyse `app/` et `public/` au niveau 8 avec `config/phpstan.neon`.

## Déploiement

Déployer sur un hébergement PHP 8.2+ avec Apache ou Nginx, définir `public/` comme racine web, installer les dépendances avec `composer install --no-dev --classmap-authoritative`, renseigner les variables d'environnement et importer les scripts SQL. Désactiver `APP_DEBUG`, forcer HTTPS, limiter les droits du compte SQL et conserver des sauvegardes automatisées.

Vercel n'exécute pas nativement une application PHP MVC persistante. Pour rester sur cette architecture, utiliser un hébergeur PHP classique ou un conteneur. Un portage vers Next.js serait un projet distinct.

## Sécurité

- mots de passe vérifiés avec `password_verify` et hashés avec `password_hash` dans le jeu de démonstration ;
- régénération de l'identifiant de session à la connexion ;
- cookies `HttpOnly`, `SameSite=Lax` et `Secure` sous HTTPS ;
- protection CSRF sur toutes les requêtes d'écriture, y compris la déconnexion ;
- autorisations vérifiées côté serveur : rôle admin et propriété du trajet ;
- contraintes métier dupliquées côté validation et en base ;
- PDO en mode exception, émulation des requêtes préparées désactivée ;
- sortie HTML systématiquement échappée.

Pour un intranet exposé à un grand nombre d'utilisateurs, ajouter au reverse proxy une limitation des tentatives de connexion et une journalisation centralisée des actions administratives.

## Licence

Projet pédagogique - usage interne.
