Application de Gestion de Boutique

Présentation

Cette application web a été développée dans le cadre du projet de Génie
Informatique (GI2). Elle permet de gérer les activités d'une boutique en
facilitant l'administration des clients, des produits et des commandes.

L'application est développée avec le framework **Laravel** et utilise
une base de données **MySQL**.

Fonctionnalités

-   Gestion des clients
-   Gestion des produits
-   Gestion des commandes
-   Génération de facture PDF

Technologies utilisées

-   Laravel
-   PHP 8+
-   MySQL
-   Bootstrap
-   HTML5
-   CSS3
-   JavaScript
-   DomPDF

Installation

``` bash
git clone https://github.com/VOTRE-NOM-UTILISATEUR/gestion-boutique.git
cd gestion-boutique
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Configurer la base de données dans le fichier `.env`.

Structure

-   app/
-   database/
-   resources/views/
-   routes/
-   public/

Auteur

Nom :Remadji

Prénom :Halmadjial

CEFOD Business School -- Génie Informatique (GI2)

## Licence

Projet académique © 2026.
