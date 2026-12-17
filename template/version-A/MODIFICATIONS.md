# Journal des modifications — Passage en MVC (Flight sans Composer)

Ce document récapitule étape par étape les modifications effectuées dans `TD-partie-1/template/version-A` pour :
1. Mettre en place l'architecture **MVC** façon **FlightPHP** **sans Composer**,
2. **Extraire le CSS** (et le JS produit) hors des templates HTML,
3. **Découper les pages HTML** en layout, partials et vues PHP dynamiques.

---

## Étape 1 : Mise en place de l'architecture MVC sans Composer

### Déplacement de la racine publique (`public/`)
- **Avant :** `app/public/assets/images/`
- **Après :** `public/assets/images/` (au même niveau que `app/`)
- **Pourquoi :** en MVC, seul le dossier `public/` doit être exposé par le serveur web afin de protéger `app/`.

### Point d'entrée, autoloader et mini-noyau Flight
- `public/index.php` : point d'entrée unique (front controller) avec un `spl_autoload_register` simple pour charger automatiquement les classes `app\...` sans Composer, suivi du chargement de `app/core/Flight.php`, `app/config/bootstrap.php` et `Flight::start()`.
- `app/core/Flight.php` : mini-noyau autonome compatible avec l'API utilisée (`Flight::set`, `Flight::get`, `Flight::map`, `Flight::register`, `Flight::route`, `Flight::request`, `Flight::render`, `Flight::notFound`, `Flight::start`).
- `public/.htaccess` : redirection des requêtes HTTP vers `public/index.php` pour Apache.
- `app/config/config.php` : paramètres centralisés (nom de l'application, chemin des vues, configuration BDD prête pour PDO).
- `app/config/bootstrap.php` : enregistrement du chemin des vues (`flight.views.path`), chargement des routes et ajout du helper `Flight::renderPage()`.
- `app/config/routes.php` : définition des routes :
  - `GET /` → `HomeController::index`
  - `GET /products` → `ProductController::list`
  - `GET /product/@id` → `ProductController::show`

### Modèle et Contrôleurs créés
- `app/models/ProductModel.php` : fournit les données du catalogue (`findAll`, `findById`, `findRelated`) à partir des 9 articles du template, prêt à être branché sur PDO.
- `app/controllers/HomeController.php` : prépare les sélections `femmes`, `hommes`, `enfants` pour la page d'accueil.
- `app/controllers/ProductController.php` : gère le catalogue (`list`, avec filtre `?category=...`) et la fiche produit (`show`, avec `Flight::notFound()` si l'ID n'existe pas).

---

## Étape 2 : Extraction du CSS et du JavaScript

### CSS centralisé
- **Fichier créé :** `public/assets/css/style.css`
- **Modifications :**
  - Suppression des balises `<style>` du `<head>` et de tous les attributs `style="..."` en ligne dans les trois pages.
  - Définition de variables CSS dans `:root` (couleurs `--bg`, `--ink`, `--muted`, `--subtle`, `--accent`, `--olive`, polices `--font-sans`, `--font-serif`, largeur `--container`).
  - Création de classes sémantiques structurées par bloc : barre promo & header, boutons/liens, hero accueil, bandeau catégories, univers, nouveautés, bannière promo, newsletter, catalogue produits, fiche produit et footer.

### JavaScript extrait
- **Fichier créé :** `public/assets/js/product.js`
- **Modification :** extraction du script de calcul quantité/prix total de `single-product.html` (lecture du prix unitaire via `data-unit-price` sur `#total`).

---

## Étape 3 : Découpage des pages du template en vues PHP

### Suppression des anciens fichiers statiques
- `app/views/index.html` → remplacé par `app/views/index.php`
- `app/views/products.html` → remplacé par `app/views/products.php`
- `app/views/single-product.html` → remplacé par `app/views/single-product.php`

### Structure de vues mise en place
- `app/views/layout.php` : squelette HTML global (`<head>`, Google Fonts, lien vers `/assets/css/style.css`, inclusion de `header.php`, zone `<?= $content ?>`, inclusion de `footer.php` et chargement optionnel de `$pageScript`).
- `app/views/partials/header.php` : barre promotionnelle supérieure + `<header>` commun avec état actif dynamique (`$activePage`).
- `app/views/partials/footer.php` : `<footer>` commun factorisé à partir des 3 pages.
- `app/views/index.php` : contenu de la page d'accueil (hero, bande catégories, 4 univers, boucles PHP pour les nouveautés Femmes/Hommes/Enfants, bannière maroquinerie, newsletter).
- `app/views/products.php` : fil d'Ariane, onglets de filtrage (`Tout`, `Femmes`, `Hommes`, `Enfants`), grille dynamique des produits et pagination.
- `app/views/single-product.php` : fil d'Ariane dynamique, galerie images, informations produit, sélecteur de quantité et section *Vous aimerez aussi*.

### Corrections de chemins effectuées
- Remplacement des chemins locaux cassés dans `index.html` (`C:/Users/User/.../assets/left-banner-image.jpg`, etc.) et des chemins relatifs `assets/images/...` par des chemins absolus depuis `public/` : `/assets/images/...`.
- Remplacement des liens `.html` (`index.html`, `products.html`, `single-product.html`) par les routes MVC (`/`, `/products`, `/product/{id}`).

---

## Arborescence finale (`version-A/`)

```text
version-A/
├── MODIFICATIONS.md
├── public/
│   ├── .htaccess
│   ├── index.php
│   └── assets/
│       ├── css/
│       │   └── style.css
│       ├── js/
│       │   └── product.js
│       └── images/
└── app/
    ├── config/
    │   ├── bootstrap.php
    │   ├── config.php
    │   └── routes.php
    ├── controllers/
    │   ├── HomeController.php
    │   └── ProductController.php
    ├── core/
    │   └── Flight.php
    ├── database/
    ├── models/
    │   └── ProductModel.php
    └── views/
        ├── layout.php
        ├── index.php
        ├── products.php
        ├── single-product.php
        └── partials/
            ├── header.php
            └── footer.php
```

---

## Lancement du projet (sans Composer)

```powershell
cd TD-partie-1\template\version-A
C:\xampp\php\php.exe -S localhost:8000 -t public
```

Puis ouvrir :
- `http://localhost:8000/` (Accueil)
- `http://localhost:8000/products` (Catalogue produits)
- `http://localhost:8000/product/2` (Fiche produit *Air Force 1 X*)
