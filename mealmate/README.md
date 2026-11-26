# MealMate - recipe & meal planner

A PHP + MySQL web application for sharing recipes, rating and commenting on
them, saving favourites, planning weekly meals and generating shopping lists.

Built with plain PHP 8 (PDO) in a classic MVC layout, MariaDB/MySQL, HTML5 and
hand-written CSS. No frameworks, no external libraries. The UI is a clean
cookbook look: serif headings, warm paper backgrounds, a tomato accent, and
pill-shaped controls. Cream, Matcha, Berry and Midnight themes can be switched
from the navbar.

Extra touches: per-recipe view counters with a "Most viewed" sort, a
"Surprise me" random-recipe button, servings scaling (half to 4x), a print-friendly
recipe sheet, rating breakdown bars, an "I made this" cook log, a step-by-step
Cook Mode that remembers progress, private recipe notes stored per account,
related recipes, a copyable shopping list with your own custom items and
persistent ticks, and planner helpers to copy or clear a whole week.

## Requirements

- XAMPP (Apache + MariaDB + PHP 8.x) or any equivalent PHP/MySQL stack

## Setup (XAMPP)

1. Copy the `mealmate` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Create the database and load demo data, either via
   [phpMyAdmin](http://localhost/phpmyadmin) (import `sql/schema.sql`, then
   `sql/seed.sql`) or from the command line:

   ```bat
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < sql\schema.sql
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < sql\seed.sql
   ```

4. If your MySQL credentials differ from the XAMPP default (`root` / empty
   password), edit `config/config.php`.
5. Open **http://localhost/mealmate/** in your browser. The `.htaccess` in the
   project root rewrites every request to the front controller.

### Alternative: built-in PHP server

```bat
cd mealmate
C:\xampp\php\php.exe -S localhost:8000 router.php
```

Then open http://localhost:8000/ (MySQL must still be running).

## Demo accounts

| Username | Password      | Role  |
|----------|---------------|-------|
| admin    | admin123      | admin |
| emre     | password123   | user  |
| gabor    | password123   | user  |

## Routing

`index.php` is the front controller. It reads `?url=` (filled in by the
`.htaccess` rewrite, or by `router.php` on the built-in server), maps the first
segment to a controller action, and passes the second segment as the id.

```
/                     HomeController::index        browse, search, filter, sort
/recipe/{id}          RecipeController::show       detail + rate/comment/plan/cook/note
/recipe-random        RecipeController::random     redirects to a random recipe
/recipe-new           RecipeController::create     new recipe form + save
/recipe-edit/{id}     RecipeController::edit       edit form + save (owner/admin)
/recipe-delete        RecipeController::delete     POST only
/favorite             RecipeController::toggleFavorite  POST only
/comment-delete       RecipeController::deleteComment   POST only
/login /register /logout     AuthController
/profile              ProfileController::index     dashboard + my recipes
/favorites            ProfileController::favorites
/planner              PlannerController::index     weekly grid + add/remove/copy/clear
/shopping             ShoppingController::index    aggregated + custom items
/shopping-check       ShoppingController::check    AJAX JSON, persists ticks
/admin /admin-users /admin-categories /admin-recipes /admin-comments
```

## Directory layout

```
mealmate/
├── index.php            Front controller: route table + dispatch
├── router.php           Same routing for the built-in PHP dev server
├── autoloader.php       PSR-style autoloader for the namespaces below
├── .htaccess            Apache rewrite: everything to index.php?url=
├── config/
│   └── config.php       BASE_URL, DB credentials, app constants, session
├── database/
│   └── Database.php     Shared PDO connection + executeQuery()
├── controllers/         Home, Recipe, Auth, Profile, Planner, Shopping, Admin
│   └── BaseController.php   renderView() + json() + request helpers
├── models/              User, Recipe, Category, Comment, MealPlan, ShoppingItem
├── repositories/        One interface + one PDO implementation per model
│                          (all SQL lives here, prepared statements only)
├── services/            Auth, User, Recipe, Interaction, Plan, Shopping, Admin
│                          (business logic, repositories injected)
├── views/
│   ├── layout/layout.php    Shared shell: nav, footer, credits, tab bar
│   ├── admin/               Dashboard, users, categories, recipes, comments
│   └── *.php                One template per page
├── includes/
│   └── helpers.php      Escaping, url(), CSRF/flash, icons, recipe cards
├── assets/css/          vanilla stylesheet (4 themes, animations)
├── assets/js/           theme picker, navigation, cook mode, form interactions
├── uploads/             recipe images (illustrations + user uploads)
└── sql/                 schema.sql + seed.sql
```
