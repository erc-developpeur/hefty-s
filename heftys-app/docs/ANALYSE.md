# HEFTY'S Burger — Analyse du projet

## 1. Point de départ

Le site actuel (`../index.html`, `../index.css`, `../new 1js.js`) est une maquette statique :

| Constat | Conséquence |
|---|---|
| HTML mal formé (`</html>` avant `<body>`, `</a>` orphelins, deux éléments `id="mySidenav"`) | rendu fragile, accessibilité nulle |
| Méga-menu rempli de textes d'un site de jardinage (« Compostage & accessoires ») | contenu copié-collé non adapté |
| Images référencées qui n'existent pas (`../SITE BURG/...`, `iPhone15PRO-PUB-APP-POINTS.png`) | images cassées |
| Catalogue injecté en JS depuis un tableau en dur | aucun back-office, prix modifiables uniquement dans le code |
| Panier = un bouton sans logique | impossible de commander |
| Slider avec 3 fois la même image | effet visuel sans contenu |
| CSS de 45 Ko pour une page | beaucoup de code mort |

**Ce qui est bon et qu'on garde : l'identité visuelle.** L'image `fond-site.png` résume la DA voulue :
- rouge vif `#FF0000` + fond crème `#FBF8F0` + noir ;
- typo très grasse, **italique / penchée** (le logo HEFTY'S est incliné vers la droite) ;
- burgers « éclatés » qui flottent, sans fond ;
- composition en **diagonales**, qui donne une impression de mouvement.

Le nouveau site reprend ces quatre règles partout : boutons et étiquettes inclinés (`skew`), titres en italique très gras, bandeaux rouges en diagonale, images détourées.

## 2. Objectif réel du projet

C'est un **projet portfolio**. Il doit montrer qu'on sait :
1. construire une application web complète côté serveur (et pas seulement une page statique) ;
2. modéliser des données et les relier entre elles ;
3. sécuriser ce qui doit l'être (authentification, droits admin, validation, CSRF) ;
4. garder un code lisible, que l'on peut expliquer ligne par ligne en entretien.

Le point 4 compte autant que les autres : un recruteur posera des questions sur le code. Il vaut mieux du Laravel simple et maîtrisé qu'une architecture avancée qu'on ne sait pas défendre.

## 3. Choix techniques

| Besoin | Choix | Pourquoi |
|---|---|---|
| Framework | **Laravel 13** | plus rapide à prendre en main que Symfony ; doc excellente ; très demandé |
| Base de données | **SQLite** | aucun serveur à installer : le projet se lance en 2 commandes. On passe à MySQL en changeant 1 ligne du `.env` |
| Vues | **Blade** + composants | pas de framework JS, le rendu se fait côté serveur |
| CSS | un seul fichier `public/css/app.css` avec des variables CSS | pas de build npm ou Vite à maintenir |
| JS | ~40 lignes de JS natif (menu mobile, messages flash) | le site marche aussi sans JS |
| Auth | contrôleurs écrits à la main avec `Auth::attempt()` | plus formateur que Breeze : on comprend ce qui se passe |
| Panier | stocké en **session** via une petite classe `App\Services\Cart` | pas besoin d'être connecté pour commander |
| Statuts de commande | **enum PHP** `OrderStatus` | type sûr, libellés centralisés |
| Tests | tests Feature PHPUnit | prouvent que le parcours de commande fonctionne |

Volontairement **non utilisés** (trop avancés pour ce projet, ou inutiles ici) : API REST + SPA, Livewire/Inertia, repositories, events/listeners, files d'attente, paiement Stripe réel.

## 4. Fonctionnalités

### Côté client
- **Accueil** : bannière reprenant `fond-site.png`, burgers mis en avant, nouveautés, bandeau promo, avis, section appli fidélité.
- **La carte** : filtre par catégorie, recherche par nom, badges « NEW » et « Indispo ».
- **Fiche produit** : description, prix, ajout au panier avec quantité.
- **Panier** : modifier les quantités, supprimer, total recalculé côté serveur.
- **Commande** : à emporter ou en livraison (l'adresse devient obligatoire), créneau, note. Une référence unique `HF-XXXXXX` est générée.
- **Compte client** : inscription, connexion, historique des commandes, **points fidélité** (1 € = 1 point, c'est la promesse « POINTS. FIDÉLITÉ. RÉALITÉ. » de la maquette).
- **Restaurants & contact** : adresses, horaires, formulaire enregistré en base.

### Côté admin (`/admin`, réservé à `is_admin = true`)
- **Tableau de bord** : CA du jour, commandes en attente, messages non lus.
- **Produits** : CRUD complet avec **upload d'image**, disponibilité, mise en avant.
- **Catégories** : CRUD, ordre d'affichage.
- **Commandes** : liste filtrable par statut, détail, changement de statut.
- **Messages** : lecture, suppression.

## 5. Modèle de données

```
users ──< orders ──< order_items >── products >── categories
contact_messages (seule)
```

- `products.price` et `orders.total` sont stockés **en centimes (entier)** pour éviter les erreurs d'arrondi des `float`.
- `order_items` **recopie** le nom et le prix du produit au moment de l'achat : si l'admin change un prix plus tard, les anciennes commandes ne bougent pas.
- `order_items.product_id` est mis à `null` si le produit est supprimé (`nullOnDelete`) : on ne perd pas l'historique.

## 6. Sécurité

- Mots de passe hachés (cast `hashed` du modèle User).
- Jeton CSRF sur tous les formulaires (`@csrf`).
- Validation serveur sur chaque formulaire, et le prix est **toujours relu en base**, jamais pris dans le formulaire.
- Middleware `admin` sur tout le groupe `/admin`.
- Une page de confirmation de commande n'est visible que par son propriétaire ou par la session qui l'a passée.
- Protection contre l'injection SQL grâce à Eloquent et aux requêtes préparées. Échappement XSS automatique avec `{{ }}`.
- Limitation de débit (`throttle`) sur la connexion et le formulaire de contact.

## 7. Pistes d'évolution (à citer en entretien)

1. Paiement en ligne avec Stripe Checkout.
2. E-mails de confirmation (`Mail` + queue).
3. Suivi de commande en temps réel (Laravel Reverb).
4. API JSON pour une vraie application mobile fidélité.
5. Codes promo et utilisation des points fidélité.
6. Déploiement (Forge, Railway ou un VPS + MySQL).
