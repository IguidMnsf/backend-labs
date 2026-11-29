# Rapport LAB8 — API REST avec Laravel

**Étudiant :** ........................................  
**Enseignant :** ........................................  
**Date :** ........................................

## 1. Objectif

Réaliser une API REST de gestion de produits avec Laravel et MySQL : créer, consulter, modifier et supprimer des produits, valider les données et faciliter la recherche.

## 2. Environnement et architecture

Le projet utilise PHP 8.4, Laravel 13 et MySQL. Les routes dirigent les requêtes vers `ProductController`. Les classes Form Request valident les entrées, les modèles Eloquent accèdent aux tables et `ProductResource` prépare les réponses JSON. Les migrations définissent les tables ; le seeder ajoute des données de démonstration.

Une catégorie peut avoir plusieurs produits. Dans ce laboratoire, la suppression d'une catégorie entraîne celle des produits associés.

## 3. Routes disponibles

| Méthode | Route | Fonction |
|---|---|---|
| GET | `/api/products` | Liste paginée et filtrable |
| POST | `/api/products` | Création d'un produit |
| GET | `/api/products/{id}` | Consultation d'un produit |
| PUT ou PATCH | `/api/products/{id}` | Modification partielle |
| DELETE | `/api/products/{id}` | Suppression |

La commande `php artisan route:list --path=api` affiche les routes effectivement enregistrées :

![Routes Laravel exécutées dans le terminal](captures-rapport/terminal-routes.png)

## 4. Création avec Postman

Une requête `POST http://127.0.0.1:8000/api/products` a été envoyée avec un corps JSON contenant le nom, la description, le prix, la quantité et l'identifiant de catégorie. La réponse réelle `201 Created` contient le produit créé dans `data` :

![Création d'un produit avec Postman, réponse 201](captures-rapport/postman-creation.png)

Pour reproduire cet essai, importer la collection `postman/LAB8-Laravel-Products-API.postman_collection.json`, démarrer le serveur et exécuter la requête de création. Un produit de démonstration « Casque LAB8 » a été conservé dans la base locale après la capture.

## 5. Recherche et validation

La liste propose la recherche par nom, les limites de prix, la pagination et le tri sur une liste de colonnes autorisées. Exemple :

```text
GET /api/products?name=Lenovo&price_min=10&price_max=9000&sort=price&direction=desc&page=1
```

Le serveur vérifie notamment les champs obligatoires, le prix, la quantité et l'existence de la catégorie. Une entrée invalide reçoit une réponse **422** ; un produit introuvable reçoit **404**. La suppression réussie renvoie **204**.

## 6. Tests automatisés

La commande `php artisan test --compact` exécute les tests fonctionnels. L'exécution ci-dessous indique **6 tests réussis et 38 assertions**. Ces tests utilisent SQLite en mémoire ; ils ne constituent pas une preuve d'exécution sur MySQL.

![Exécution des tests Laravel](captures-rapport/terminal-tests.png)

L'API a également été exercée localement avec MySQL pour les opérations CRUD, le filtrage et la validation.

## 7. Conclusion

Ce laboratoire illustre la création d'une API structurée avec les routes, les contrôleurs, la validation, Eloquent, les migrations et les ressources Laravel. Laravel regroupe ces outils dans un même framework ; avec Express ils sont généralement assemblés séparément, tandis que Spring Boot propose des composants comparables dans l'écosystème Java.
