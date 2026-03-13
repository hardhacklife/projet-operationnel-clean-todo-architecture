## Clean Todo – Laravel 12

Application de gestion de todos construite avec Laravel 12, en mettant l’accent sur :

- **Clean Architecture / SOLID**.
- **Interface unique** : création, édition inline, changement de statut et suppression se font **sur la page d’index**.
- **PostgreSQL** comme base de données.

---

## Prérequis

- **PHP** \>= 8.2
- **Composer**
- **PostgreSQL**
- **Node.js** (optionnel si tu veux builder les assets front)

---

## Installation & démarrage

Depuis la racine du projet (`clean-todo`) :

```bash
composer install

# Copier et adapter la config d'environnement au besoin
cp .env.example .env
```

Configurer la base de données dans `.env` (exemple actuel) :

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=todo-v1
DB_USERNAME=username
DB_PASSWORD=password
```

Puis :

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

L’application est accessible sur `http://localhost:8000`.

---

## Fonctionnalités

- **Liste des todos** sur `/` (`TodoController@index`, vue `resources/views/index.blade.php`).
- **Création** :
  - Formulaire en haut de la page d’index (titre, description, statut).
  - Envoi sur la route `todos.store` (`POST /todos`).
- **Édition inline** :
  - Chaque ligne du tableau possède des champs éditables (`title`, `description`).
  - Un bouton **icône “save”** envoie un `PUT` sur `todos.update` (`/todos/{id}`).
- **Changement de statut** (OCP) :
  - Boutons icône pour passer un todo en **En attente**, **Terminé**, **Archivé**.
  - Utilise la route `todos.changeStatus` (`PATCH /todos/{id}/status/{status}`).
  - Architecture ouverte/fermée via des actions de statut dans le domaine (voir plus bas).
- **Suppression** :
  - Bouton icône “trash” dans la colonne Actions.
  - Route `todos.destroy` (`DELETE /todos/{id}`).

Les statuts sont affichés en français dans la liste (`En attente`, `Terminé`, `Archivé`).

---

## Architecture – gestion des statuts (OCP)

La gestion des statuts respecte le **Open/Closed Principle** :
on **ajoute** de nouveaux comportements via des classes, sans modifier le cas d’usage existant.

- **Contrat d’action de statut**
  `app/Domain/Todo/Contracts/TodoStatusAction.php`
  Chaque action de statut implémente :
  - `supports(string $status): bool`
  - `handle(\App\Models\Todo $todo): void`

- **Implémentations existantes** :
  - `TodoPendingStatus` (`pending`)
  - `TodoDoneStatus` (`done`)
  - `TodoArchiveStatus` (`archived`)

- **Cas d’usage** :
  `app/Domain/Todo/Services/ChangeTodoStatusService.php` implémente
  `ChangeTodoStatusInterface` et reçoit une collection d’actions (`TodoStatusAction[]`), taggées dans `AppServiceProvider`.

- **Enregistrement dans le conteneur** (`app/Providers/AppServiceProvider.php`) :
  - Bind de `ChangeTodoStatusInterface` vers `ChangeTodoStatusService`.
  - Tag de chaque implémentation de `TodoStatusAction`.
  - Injection des actions taggées dans le service.

**Ajouter un nouveau type de statut** (ex. `in_progress`) :
1. Créer une classe `TodoInProgressStatus` qui implémente `TodoStatusAction`.
2. L’enregistrer dans le tag `'todo.status.actions'` dans `AppServiceProvider`.

---

## Structure des principales classes

- **Modèle** : `app/Models/Todo.php`
  - Champs principaux : `title`, `description`, `status`.
  - `fillable` configuré pour ces attributs.

- **Repositories** :
  - `BasePsqlRepository` (`app/Repositories/BasePsqlRepository.php`) : CRUD générique basé sur Eloquent.
  - `TodoRepository` (`app/Repositories/todo/TodoRepository.php`) : spécialisation pour `Todo`.

- **Contrôleur** : `app/Http/Controllers/TodoController.php`
  - Injecte `TodoRepository`.
  - Méthodes : `index`, `store`, `update`, `destroy`, `changeStatus`.

- **Routes** : `routes/web.php`
  - `/` → `todos.index`
  - `/todos` (POST) → `todos.store`
  - `/todos/{id}` (PUT) → `todos.update`
  - `/todos/{id}` (DELETE) → `todos.destroy`
  - `/todos/{id}/status/{status}` (PATCH) → `todos.changeStatus`

---

## Tests

Aucun test spécifique au domaine n’a encore été ajouté.
Tu peux utiliser Pest / PHPUnit déjà installés via :

```bash
php artisan test
```
