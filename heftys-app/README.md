# HEFTY'S Burger — Laravel

Site de commande en ligne pour un restaurant de smash burgers fictif, avec back-office.
Projet portfolio : Laravel 13, Blade, SQLite, CSS natif (pas de build front).

> L'analyse du projet et les choix techniques sont dans [docs/ANALYSE.md](docs/ANALYSE.md).

## Fonctionnalités

**Client** : carte filtrable avec recherche, fiche produit, panier en session, commande à emporter ou en livraison, compte client avec historique et points fidélité, page restaurants avec formulaire de contact.

**Admin** (`/admin`) : tableau de bord, CRUD produits avec upload d'image, CRUD catégories, suivi et changement de statut des commandes, lecture des messages.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Puis ouvrir http://localhost:8000

### Comptes de démo (créés par le seeder)

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Admin | admin@heftys.test | password |
| Client | client@heftys.test | password |

## Tests

```bash
php artisan test
```

Les tests couvrent : pages publiques, recherche, commande invité, prix recalculé côté serveur, frais de livraison, points fidélité, produit indisponible, accès aux commandes, protection de l'admin, création de produit.

## Où regarder dans le code

| Sujet | Fichier |
|---|---|
| Routes | `routes/web.php` |
| Panier en session | `app/Services/Cart.php` |
| Création de commande (transaction) | `app/Http/Controllers/CheckoutController.php` |
| Statuts de commande (enum) | `app/Enums/OrderStatus.php` |
| Validation produit (Form Request) | `app/Http/Requests/ProductRequest.php` |
| Middleware admin | `app/Http/Middleware/EnsureUserIsAdmin.php` |
| Schéma de la base | `database/migrations/` |
| Données de démo | `database/seeders/DatabaseSeeder.php` |
| Charte graphique | `public/css/app.css` |
