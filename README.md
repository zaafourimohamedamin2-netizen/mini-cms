# Mini CMS — Laravel (Sessions 02 à 13)

Projet pédagogique basé sur les ateliers « Framework Côté Serveur » : routage, contrôleurs, Blade, migrations, Eloquent, CRUD, relations, factories/seeders, Form Requests, validation, middleware, authentification manuelle, Gates, Policies, Pest et API REST Resources.

## Installation Windows
Prérequis : PHP 8.3+, Composer 2, extensions PDO SQLite/OpenSSL/Mbstring/Tokenizer/XML/Ctype/JSON/Fileinfo, Git.

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate:fresh --seed
php artisan serve
```
Ouvrir http://127.0.0.1:8000. Si le fichier SQLite existe déjà, ne pas refaire `New-Item`.

## Comptes de démonstration
| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `test@example.com` | `password` |
| Auteur | `auteur@example.com` | `password` |

Les mots de passe sont des identifiants de démonstration : changez-les avant tout déploiement.

## Fonctions
- Site public : accueil, liste paginée, détail, archives, filtre catégorie/tag.
- Authentification manuelle : inscription, connexion, déconnexion.
- CRUD articles et publication/dépublication.
- Brouillons : visiteur voit les articles publiés ; auteur voit aussi ses brouillons ; admin voit tous.
- CRUD catégories et tags réservé à l'admin.
- Relations Eloquent : Post belongsTo User et Category ; Post belongsToMany Tag.
- Validation Form Requests, middleware `writable` et `admin`, Gate et Policy.
- Tests Pest.
- API JSON publique en lecture seule : `GET /api/posts`, `GET /api/posts/{post}` avec pagination et Resources.

## API
```powershell
curl.exe -H "Accept: application/json" "http://127.0.0.1:8000/api/posts?per_page=2"
curl.exe -H "Accept: application/json" "http://127.0.0.1:8000/api/posts/1"
```
`per_page` accepte 1 à 100. Un brouillon renvoie 403 via l'API, même pour un administrateur.

## Commandes utiles
```bash
php artisan route:list
php artisan route:list --middleware=admin
php artisan migrate:status
php artisan migrate:fresh --seed
php artisan test
```

## Structure
- `app/Models` : User, Post, Category, Tag.
- `app/Http/Controllers` : contrôleurs web et API.
- `app/Http/Requests` : validation et autorisation.
- `app/Policies`, `app/Providers`, `app/Http/Middleware` : sécurité.
- `resources/views` : interfaces Blade.
- `database/migrations`, `factories`, `seeders` : SQLite et données.
- `routes/web.php`, `routes/api.php` : routes web et API.

Le dossier `vendor/` n'est pas inclus dans l'archive : `composer install` le génère sur ton ordinateur. Le code source est construit à partir des sessions 02 à 13 fournies ; l'exécution complète doit être vérifiée après installation des dépendances.
