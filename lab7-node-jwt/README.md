# LAB7 — Authentification JWT et autorisation

API Node.js / Express / MySQL reprenant les produits et catégories du LAB6 et ajoutant bcrypt, JWT et les rôles `USER` et `ADMIN`. Le projet conserve les modules CommonJS du LAB6 plutôt que de convertir tous ses fichiers en modules ES.

## Installation

Prérequis : Node.js 20 ou plus, npm et MySQL 8. Exécuter `sql/create_database.sql` avec un compte habilité à créer une base. Pour charger les exemples une seule fois dans une base vide, exécuter ensuite `sql/seed_data.sql`. Créer un utilisateur MySQL dédié et limiter ses droits à `SELECT`, `INSERT`, `UPDATE` et `DELETE` sur `lab7_products`.

```powershell
npm install
Copy-Item .env.example .env
```

Modifier `.env` avec les paramètres locaux et une clé `JWT_SECRET` aléatoire d'au moins 32 caractères. Ne pas publier `.env`, les mots de passe ni les jetons. Par défaut, le jeton expire après une heure. Démarrer l'API :

```powershell
npm start
```

L'API écoute uniquement sur `127.0.0.1`, port 3002 si `PORT=3002`. Lorsqu'il est défini, `CORS_ORIGIN` autorise uniquement l'origine indiquée.

## Endpoints et rôles

| Méthode | Route | Accès |
|---|---|---|
| POST | `/api/auth/register` | Public, compte toujours créé en USER |
| POST | `/api/auth/login` | Public, renvoie le jeton et le rôle |
| GET | `/api/auth/me` | Jeton valide, sans mot de passe dans la réponse |
| GET | `/api/products`, `/api/products/search`, `/api/products/:id` | USER ou ADMIN authentifié |
| POST, PUT, DELETE | `/api/products`, `/api/products/with-category`, `/api/products/:id` | ADMIN |
| GET | `/api/categories`, `/api/categories/:id` | USER ou ADMIN authentifié |
| POST, PUT, DELETE | `/api/categories`, `/api/categories/:id` | ADMIN |

Un jeton absent entraîne `401`, un jeton invalide ou expiré `403`, un rôle insuffisant `403`, et une ressource absente `404`. Les doublons d'utilisateur renvoient `409`. L'API ne permet pas de choisir le rôle lors de l'inscription. Pour le test ADMIN, inscrire un compte normalement puis, avec un compte MySQL administrateur, promouvoir explicitement ce compte :

```sql
USE lab7_products;
UPDATE users SET role = 'ADMIN' WHERE email = 'adresse-du-compte@example.test';
```

Se reconnecter après la promotion pour obtenir un nouveau jeton. Les droits restent ceux inscrits dans le jeton jusqu'à son expiration : la modification ou suppression d'un compte ne révoque pas les jetons déjà émis. Un déploiement réel exige notamment HTTPS, une politique d'expiration/révocation et une limitation des tentatives de connexion ; ce lab n'implémente pas les refresh tokens ni le rate limiting.

## Postman

Importer `postman/LAB7-JWT.postman_collection.json`. Dans les variables locales de la collection, renseigner `userEmail`, `userPassword`, `adminEmail` et `adminPassword`. Exécuter l'inscription et la connexion USER, créer puis promouvoir séparément le compte ADMIN avec SQL, puis exécuter la connexion ADMIN. Les requêtes de connexion enregistrent automatiquement le jeton dans la variable correspondante. Ne pas partager les valeurs courantes et ne pas photographier les corps contenant un mot de passe, les réponses de connexion ou les en-têtes Authorization.

## Vérification

`npm test` exécute des tests automatisés avec une base simulée. Avec la base locale initialisée, les variables DB configurées et l'API déjà démarrée, `node scripts/verification-locale.js` exécute les parcours réels sur MySQL. Ce script crée des comptes et un produit temporaires puis supprime uniquement ces enregistrements.
