# LAB8 — API REST Laravel

API pédagogique de produits avec Laravel 13, PHP 8.3+ et MySQL. Elle n'implémente pas d'authentification : elle est destinée au développement local, pas à une exposition publique.

## Installation

1. Installer PHP 8.3 ou supérieur, Composer et MySQL, avec les extensions PHP requises par Laravel, dont `pdo_mysql`.
2. Créer une base MySQL vide `lab8` et un utilisateur disposant des droits nécessaires sur cette base uniquement.
3. Dans le dossier du projet :

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Configurer `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans `.env`, selon votre installation. Ne jamais publier `.env`.

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan serve --host=127.0.0.1 --port=8000
```

Le seeder ajoute deux catégories et deux produits de démonstration. La suppression d'une catégorie supprime ses produits associés conformément au sujet. Ne pas utiliser `migrate:fresh` sur une base contenant des données à conserver.

Sur la machine du laboratoire, MySQL utilise le port **33316** et le script `demarrer-lab8.ps1` à la racine du projet fournit les identifiants chiffrés sans les enregistrer dans le dépôt. Démarrer d'abord MySQL avec `C:\Users\monsi\Documents\Labs\mysql-labs-local\demarrer-mysql.ps1` si nécessaire.

Depuis le dossier du projet, lancer `powershell -ExecutionPolicy Bypass -File .\demarrer-lab8.ps1`. Ce script est propre à cette machine et nécessite la clé locale et les secrets MySQL existants ; ailleurs, utiliser la configuration `.env` standard ci-dessus.

## API

Base : `http://127.0.0.1:8000/api/products`. Utiliser `Accept: application/json`, ainsi que `Content-Type: application/json` pour les requêtes avec corps.

| Méthode | Route | Résultat |
|---|---|---|
| GET | `/api/products` | Liste paginée |
| POST | `/api/products` | Création, 201 |
| GET | `/api/products/{id}` | Produit, 200 ou 404 |
| PUT/PATCH | `/api/products/{id}` | Mise à jour partielle, 200 |
| DELETE | `/api/products/{id}` | Suppression, 204 |

Exemple : `GET /api/products?name=Lenovo&price_min=10&price_max=9000&sort=price,quantity&direction=desc&page=1`.
Les colonnes de tri autorisées sont `id`, `name`, `price`, `quantity` et `created_at`; les colonnes inconnues sont ignorées et l'ID assure un ordre stable. La liste contient 10 produits par page et conserve les filtres dans les liens.

```json
{"name":"Casque audio","description":"Bluetooth","price":49.90,"quantity":5,"category_id":1}
```

Le nom, le prix et la quantité sont obligatoires à la création ; le prix et la quantité doivent être positifs ou nuls. Le prix est limité à deux décimales et à 999999,99. La catégorie est facultative mais doit exister si elle est fournie. Une erreur de validation retourne 422. Les réponses produit sont enveloppées dans `data` ; la liste comprend aussi `links` et `meta`.

## Postman et tests

Importer `postman/LAB8-Laravel-Products-API.postman_collection.json` dans Postman. Les variables de collection comprennent `base_url` et `product_id` ; la requête de création met à jour cet identifiant.

```powershell
php artisan route:list --path=api
php artisan test
```

Les tests automatisés utilisent SQLite en mémoire, indépendamment de la base MySQL locale.
