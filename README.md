# Restaurant Management App

Application web de gestion de restaurant développée avec Laravel. Elle permet de gérer les plats, les catégories, les jours de disponibilité, et plus encore. Interface épurée avec une pagination personnalisée et des icônes Bootstrap Icons.

## Fonctionnalités

- **Gestion des plats** : création, édition, suppression, affichage avec pagination.
- **Catégories de plats** : organisation par type (entrée, plat principal, dessert...).
- **Disponibilité** : plats permanents ou disponibles certains jours de la semaine.
- **Upload d'images** : chaque plat peut avoir une image stockée localement.
- **Interface responsive** : tableaux stylisés avec cartes et badges.
- **Pagination personnalisée** : flèches en icônes et design harmonisé avec le thème de l'application.

## Technologies utilisées

- **Backend** : PHP 8.1+, Laravel 10
- **Base de données** : MySQL / MariaDB
- **Frontend** : HTML5, CSS3, Bootstrap 5, Bootstrap Icons
- **Outils** : Composer, NPM (optionnel pour les assets), Git

## Prérequis

- PHP >= 8.1
- Composer installé
- MySQL / MariaDB
- Node.js et NPM (si vous utilisez Vite ou des assets supplémentaires)
- Git

## Installation

1. **Cloner le dépôt**  
   ```bash
   git clone https://github.com/votre-utilisateur/restaurant-app.git
   cd restaurant-app

2. **Installer les dépendances PHP**

bash
composer install
3. **Installer les dépendances Node** 

bash
npm install && npm run build

4. **Configuration de l'environnement**

Copier le fichier .env.example en .env :

bash
cp .env.example .env

5. **Faire les migrations & les seeders et lier le stockage**

php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve

6.  **Lancer le serveur**

php artisan serve