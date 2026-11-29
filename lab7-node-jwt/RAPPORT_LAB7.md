# Rapport LAB7 — Authentification et autorisation JWT

**Étudiant :** à compléter

**Enseignant :** à compléter

**Date :** à compléter

## 1. Objectif

Sécuriser l'API de produits du LAB6 en distinguant l'authentification (identifier l'utilisateur) de l'autorisation (vérifier ses droits). Les données sont stockées dans MySQL et les accès sont contrôlés par des jetons JWT.

## 2. Réalisation

- Une base séparée `lab7_products` contient les tables `users`, `products` et `categories`.
- L'inscription valide les données, hache le mot de passe avec bcrypt et crée toujours un compte `USER`. Les contraintes SQL évitent les doublons.
- La connexion vérifie le mot de passe et signe un JWT contenant l'identifiant et le rôle ; sa durée par défaut est d'une heure.
- Le middleware `authenticate` vérifie la signature et l'expiration. `authorize` réserve les opérations d'écriture aux administrateurs.
- Les routes de produits et catégories nécessitent une authentification ; les lectures sont ouvertes aux utilisateurs connectés. Les requêtes SQL utilisent des paramètres.
- L'API conserve l'architecture du LAB6 : routes, contrôleurs, services et repositories. L'authentification utilise le pool MySQL directement depuis son contrôleur, comme dans l'énoncé.

## 3. Environnement de démonstration

Sur ce poste, MySQL écoute sur `127.0.0.1:33316` et l'API LAB7 sur `127.0.0.1:3002`. La clé JWT et les identifiants MySQL ne figurent pas dans le dépôt. La base du LAB7 est distincte de celle du LAB6.

## 4. Captures d'exécution

### Inscription dans Postman

Une requête réelle `POST /api/auth/register` renvoie **201 Created**. Le corps contenant le mot de passe est masqué.

![Inscription dans Postman](captures-rapport/postman-inscription.png)

### Tests automatisés

Les quatre tests utilisent une base simulée pour vérifier la validation, le hachage, la connexion, le profil et les rôles.

![Tests npm](captures-rapport/terminal-tests.png)

### Parcours complet avec MySQL

Le script effectue de vraies requêtes sur l'API locale et vérifie les données dans MySQL : accès sans jeton **401**, inscription **201**, connexion et profil **200**, création refusée à USER **403**, création autorisée à ADMIN **201**, mauvais mot de passe **401**. Les données créées par ce script sont ensuite supprimées.

![Scénarios locaux](captures-rapport/terminal-mysql.png)

## 5. Conclusion et limites

Le LAB7 montre comment combiner bcrypt, JWT, les middlewares Express et MySQL pour protéger une API. Le dépôt fournit les scripts SQL, les instructions et une collection Postman. Les exercices avancés sur le refresh token, la suppression de compte et les journaux de tentatives ne sont pas inclus. Pour la production, ajouter HTTPS, limitation des tentatives et mécanisme de révocation.
