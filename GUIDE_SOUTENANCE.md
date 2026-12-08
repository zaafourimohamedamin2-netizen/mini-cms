# Dossier de présentation — Mini CMS

## 1. Présentation
Mini CMS est une application web de gestion de contenu. Elle permet aux visiteurs de consulter les articles publiés, aux auteurs de créer et gérer leurs propres articles, et à l'administrateur de gérer les catégories et les tags ainsi que l'ensemble des articles.

## 2. Objectifs
- Mettre en pratique le modèle MVC de Laravel.
- Créer des routes nommées et des contrôleurs RESTful.
- Construire des vues réutilisables avec Blade.
- Persister les données avec SQLite, les migrations et Eloquent.
- Réaliser un CRUD complet.
- Gérer les relations 1-N et N-N.
- Valider les formulaires avec Form Requests.
- Protéger les routes avec middleware, Gates et Policies.
- Tester les fonctionnalités avec Pest.
- Exposer une API REST JSON avec API Resources.

## 3. Acteurs et cas d'utilisation
- Visiteur : consulter la liste et le détail des articles publiés, filtrer par catégorie ou tag, créer un compte et se connecter.
- Auteur : créer un article, modifier/supprimer ses propres articles, publier/dépublier ses articles, consulter ses brouillons.
- Administrateur : toutes les actions de l'auteur, consulter les brouillons de tous, gérer catégories et tags.
- Client API : lire la liste paginée des articles publiés et consulter un article publié.

## 4. Architecture MVC
1. Le navigateur envoie une requête HTTP.
2. Le routeur (`routes/web.php` ou `routes/api.php`) choisit la route.
3. Le middleware vérifie l'authentification, le rôle et le mode lecture seule.
4. Le contrôleur prépare l'action et interroge les modèles Eloquent.
5. Le modèle lit ou modifie SQLite.
6. Le contrôleur retourne une vue Blade ou une Resource JSON.

## 5. MCD / MLD
- USER (id, name, email, password, role)
- POST (id, title, slug, excerpt, body, is_published, published_at, user_id, category_id)
- CATEGORY (id, name, slug)
- TAG (id, name, slug)
- POST_TAG (id, post_id, tag_id)

Relations :
- USER 1,N POST : un auteur possède plusieurs articles ; un article appartient à un auteur.
- CATEGORY 1,N POST : une catégorie contient plusieurs articles ; un article appartient à zéro ou une catégorie.
- POST N,N TAG : un article peut avoir plusieurs tags et un tag peut appartenir à plusieurs articles. La table pivot est `post_tag`.

## 6. CRUD des articles
- Create : formulaire `posts.create`, validation `StorePostRequest`, méthode `store`.
- Read : `index` pour la liste, `show` pour le détail.
- Update : formulaire `edit`, validation `UpdatePostRequest`, méthode `update`.
- Delete : méthode `destroy`, protégée par `PostPolicy`.

## 7. Sécurité
- Les mots de passe sont hachés avec `Hash::make` (et le cast `hashed`).
- `Auth::attempt` vérifie les identifiants.
- La session est régénérée après connexion.
- Le rôle `role` n'est pas dans `$fillable` : un formulaire ne peut pas devenir administrateur.
- Le middleware `admin` protège le back-office.
- Le Gate `manage-categories` / `manage-tags` réserve le taxonomie à l'administrateur.
- `PostPolicy` autorise un auteur à modifier/supprimer son article et l'administrateur à gérer tous les articles.
- `EnsureSiteIsWritable` bloque les requêtes d'écriture si `SITE_READ_ONLY=true`.

## 8. API REST
- `GET /api/posts` : articles publiés, pagination `per_page`, données transformées par `PostResource`.
- `GET /api/posts/{post}` : détail d'un article publié.
- `CategoryResource` structure les informations de catégorie.
- `whenLoaded` inclut les relations seulement lorsqu'elles sont chargées.
- Les dates sont retournées en ISO 8601.
- Erreurs attendues : 404 article inconnu, 403 brouillon non accessible, 422 paramètre `per_page` invalide.

## 9. Questions fréquentes de soutenance
**Q1. C'est quoi un CMS ?**  
Un Content Management System est une application qui permet de créer, organiser, modifier et publier du contenu sans intervenir directement dans le code.

**Q2. Pourquoi Laravel ?**  
Laravel fournit une architecture MVC, un routeur, Eloquent ORM, Blade, la validation, l'authentification et des outils de test.

**Q3. Explique MVC.**  
Model représente les données et les règles d'accès aux données ; View affiche l'interface ; Controller reçoit la requête, coordonne le traitement et retourne une réponse.

**Q4. C'est quoi une migration ?**  
Un fichier versionné qui décrit la structure de la base de données et permet de la créer ou de la modifier.

**Q5. C'est quoi Eloquent ?**  
L'ORM de Laravel. Il permet de manipuler les tables sous forme de modèles PHP et de définir les relations entre eux.

**Q6. Quelle différence entre hasMany et belongsTo ?**  
`hasMany` est placé du côté du parent qui possède plusieurs éléments ; `belongsTo` est placé du côté de l'élément qui contient la clé étrangère.

**Q7. Pourquoi une table pivot ?**  
Pour représenter la relation plusieurs-à-plusieurs entre posts et tags.

**Q8. C'est quoi CRUD ?**  
Create, Read, Update, Delete : les quatre opérations fondamentales de gestion des données.

**Q9. Pourquoi Form Request ?**  
Pour regrouper la validation et l'autorisation d'une requête en dehors du contrôleur.

**Q10. Différence entre middleware, Gate et Policy ?**  
Middleware filtre une requête avant le contrôleur ; Gate définit une capacité générale ; Policy regroupe les autorisations liées à un modèle précis.

**Q11. Pourquoi `with()` ?**  
Pour charger les relations en avance et éviter une requête SQL répétée par article (problème N+1).

**Q12. Pourquoi le rôle n'est pas dans `$fillable` ?**  
Pour empêcher qu'un utilisateur modifie son rôle en envoyant simplement un champ `role` depuis un formulaire.

**Q13. À quoi sert Pest ?**  
À écrire et exécuter des tests automatisés qui vérifient les réponses HTTP, les autorisations et les données enregistrées.

**Q14. C'est quoi une API REST ?**  
Une interface qui permet à un autre programme d'accéder à des ressources via HTTP et de recevoir des données structurées, ici en JSON.

**Q15. Pourquoi API Resource ?**  
Pour choisir les champs retournés, uniformiser le JSON, formater les dates et contrôler l'inclusion des relations.

**Q16. Pourquoi pagination ?**  
Pour afficher ou retourner les données par pages et éviter de charger toute la table en une seule fois.

**Q17. Que signifie 403, 404 et 422 ?**  
403 : accès interdit ; 404 : ressource introuvable ; 422 : données envoyées invalides.

**Q18. Quel est le rôle de Git ?**  
Git suit l'historique des modifications. Les commits enregistrent des étapes du travail et GitHub héberge le dépôt distant.

## 10. Commandes à connaître
```bash
php artisan route:list
php artisan migrate:status
php artisan migrate:fresh --seed
php artisan make:model Post -m
php artisan make:controller PostController --resource
php artisan make:request StorePostRequest
php artisan test
git status
git add -A
git commit -m "Ajouter le CRUD des articles"
git push
```
