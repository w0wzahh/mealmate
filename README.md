# MealMate - Project Documentation

> **Course:** Web Programming project documentation
> **Student:** Emre Karaaslan (w0wzahh) · **Neptun:** ZNA3O4
> **Built with:** PHP 8 · MariaDB/MySQL · HTML5 · plain CSS and JS
> **Links:** github.com/w0wzahh · w0wzahh.link

This is the Markdown copy of `ZNA3O4_MealMate_Documentation.docx`. Same
content, kept here for easy reading on GitHub. The app itself lives in
[`mealmate/`](mealmate/) with its own README.

---

## Screenshots

| Home | Recipe page |
|:---:|:---:|
| ![](screenshots/home.png) | ![](screenshots/recipe.png) |
| **Weekly planner** | **Shopping list** |
| ![](screenshots/planner.png) | ![](screenshots/shopping.png) |
| **Midnight theme** | **Ember theme** |
| ![](screenshots/theme-midnight.png) | ![](screenshots/theme-ember.png) |

<p align="center">
  <img src="screenshots/mobile.png" height="560" alt="Mobile layout"><br>
  <b>Mobile layout</b>
</p>

## 1. What is MealMate?

MealMate is a recipe-sharing website I built for this course. The idea came
from a pretty ordinary problem: I keep a list of recipes I like, but I still
end up standing in front of the fridge most evenings wondering what to make.
So the site does three connected things: it stores recipes with photos and
step-by-step methods, it lets you lay out the coming week on a
breakfast/lunch/dinner grid, and it turns that plan into a shopping list
automatically.

Everything is server-rendered PHP 8 talking to a MariaDB database. The front
end is hand-written HTML5, CSS and JavaScript, no frameworks, as required. I
wanted the site to feel like an actual product rather than a demo, so there's
also theming, a mobile layout with a bottom tab bar, and a few smaller
features like a step-by-step cook mode and private per-recipe notes.

### A note on development

The version I submitted for grading is frozen as the `v1.0.0` release.
Everything after that on `main` is me continuing the project past the
assignment: a full visual redesign, polish and small fixes along the way.
MealMate ended up as something I genuinely want other people to be able to
use, so the repository keeps moving. The commit history shows the work as it
happened.

## 2. What it does

There are two roles in the system: normal users and admins.

### 2.1 Things anyone can do (no account needed)

- Browse all recipes with pagination.
- Search by title, description or ingredient name; filter by category and
  difficulty; sort by newest, oldest, top rated, most viewed or quickest.
- Open recipe pages: photo, timings, servings, difficulty, average rating
  with a star breakdown, view count, ingredients, method, comments.
- Scale ingredient quantities from half up to 4x, print a clean recipe sheet,
  jump to a random recipe, see related recipes from the same category.
- Switch between four colour themes (Paper, Matcha, Ember, Midnight). The
  choice is remembered between visits.

### 2.2 Things registered users can do

- Register and log in (bcrypt passwords, session auth).
- Post, edit and delete their own recipes, including a photo upload and as
  many ingredient/step rows as needed.
- Rate recipes 1-5 stars (one rating per user, can be changed), comment, and
  delete their own comments.
- Save recipes as favourites and mark ones they actually cooked.
- Keep private notes on any recipe. Only they can see them.
- Profile page with their stats: recipes posted, ratings received,
  favourites, comments, planned meals, cooked count.
- Plan the week on the 7-day grid, copy last week's plan over, or clear a
  week entirely.
- Get a shopping list generated from the plan. Same ingredients are summed
  together and labelled with which recipes need them. Add their own items,
  tick things off (ticks are saved straight to the database), and copy the
  whole list to the clipboard.

### 2.3 What admins can do

- Dashboard with live counts and the newest users and recipes.
- Promote or demote users, delete accounts.
- Add, rename and delete categories.
- Edit or delete any recipe and remove any comment.

## 3. How it's built

The project follows a classic MVC layout. A single front controller
(`index.php`) reads the route from `.htaccess`'s rewrite rule, looks it up in
a small route table, and calls the matching controller action. Controllers
stay thin: they pull input, call a service, and render a view. Services hold
the actual logic and get their repositories injected through the constructor,
which keeps every SQL statement in the repository layer. Models are simple
typed objects with `fromArray()` factories and getters, and every page
renders inside one shared `views/layout/layout.php` shell. All actions that
change data are POST-only, redirect after success (post/redirect/get), and
protected by a CSRF token.

| Part       | What I used                                                                          |
|------------|--------------------------------------------------------------------------------------|
| Back end   | PHP 8.2, OOP MVC (controllers, services, repositories with interfaces, models), PDO prepared statements |
| Database   | MariaDB/MySQL (utf8mb4, InnoDB, foreign keys)                                        |
| Front end  | HTML5, one hand-written CSS file using custom properties; the four themes are just different variable sets |
| JavaScript | Vanilla JS: theme picker, custom dropdowns, mobile nav, cook mode, servings scaler, clipboard, the `fetch()` calls that save shopping ticks |
| Server     | Apache via XAMPP (`.htaccess` rewrites), `php -S` via `router.php`                   |

The folders map straight onto the pattern: `config/` for constants and the
session setup, `database/Database.php` for the shared PDO connection,
`controllers/` + `services/` + `repositories/` + `models/` as the MVC layers,
and `views/` for the templates. Classes autoload by namespace, so
`Controllers\RecipeController` resolves to
`controllers/RecipeController.php` without any `require`s. Direct web access
to `views/` and `includes/` is blocked with `.htaccess`, and `uploads/` has
PHP execution turned off so an uploaded file can never run as code.

## 4. Database

The schema is fourteen tables in third normal form. The part that took the
most thinking was ingredient normalisation: ingredient names live in their
own table, and recipes link to them through a junction table that carries the
quantity, unit and an optional note. That way "egg" exists once and gets
reused by every recipe. The same junction pattern covers ratings, favourites
and cook marks, all with composite primary keys so duplicates are impossible
at the database level.

| Table                | What it's for                                                              |
|----------------------|----------------------------------------------------------------------------|
| `users`              | username, email, password_hash, role (user/admin)                          |
| `categories`         | recipe categories, managed by admins                                       |
| `recipes`            | title, description, image, times, servings, difficulty, view count; FK to users and categories |
| `ingredients`        | unique ingredient names shared by all recipes                              |
| `recipe_ingredients` | recipe ↔ ingredient with quantity, unit, note                              |
| `recipe_steps`       | the method, one row per step with a step number                            |
| `ratings`            | user ↔ recipe, 1-5 stars (composite PK)                                    |
| `comments`           | comment text with author and timestamp                                     |
| `favorites`          | user ↔ recipe saved items (composite PK)                                   |
| `cooks`              | user ↔ recipe "I made this" marks (composite PK)                           |
| `meal_plans`         | user + date + slot (breakfast/lunch/dinner) → recipe                       |
| `shopping_checks`    | which generated items each user ticked, per week                           |
| `shopping_items`     | hand-added items per user and week                                         |
| `recipe_notes`       | a private note per user per recipe                                         |

Two details worth mentioning: `meal_plans` has a UNIQUE key on
`(user_id, plan_date, slot)`, so adding a meal to an occupied slot is just an
`INSERT ... ON DUPLICATE KEY UPDATE`, so replacing the meal is automatic and
needs no extra code, and the same upsert makes copy-last-week a single
`INSERT ... SELECT`. And the shopping list is one query: join plans to
ingredients and `GROUP BY` name + unit with `SUM(quantity)`.

## 5. Security

- **SQL injection:** every single query uses prepared statements with bound
  parameters, so user input is never concatenated into SQL.
- **Passwords:** bcrypt via `password_hash()` / `password_verify()`; the
  session id is regenerated on login.
- **XSS:** all output goes through one escaping helper (`htmlspecialchars`
  with `ENT_QUOTES`).
- **CSRF:** every form and the `fetch()` endpoint send a per-session token,
  checked with `hash_equals()`. Failed checks get a 403.
- **Uploads:** only JPG/PNG/WebP/GIF, verified by `mime_content_type()`
  rather than trusting the client, 3 MB cap, random filenames, and PHP
  execution disabled in the upload folder.
- **Authorisation:** ownership checks on edit/delete, a `require_admin()`
  guard on every admin page.

## 6. Interesting implementation bits

### 6.1 The recipe form

Ingredients are submitted as parallel arrays (`ing_qty[]`, `ing_unit[]`,
`ing_name[]`, …). On save, each name goes through a find-or-create inside a
transaction: look it up in the ingredients table, insert it only if it's new.
That keeps the ingredient dictionary clean while still letting people type
whatever they want. A `<datalist>` suggests existing names to encourage
reuse.

### 6.2 Star rating without JavaScript

The rating widget is five radio buttons laid out in reverse order, so the CSS
`~` sibling selector paints every star up to the one you're hovering, no JS
involved. Next to it, a `GROUP BY stars` query feeds the 5→1 bar chart
showing how ratings are distributed.

### 6.3 Planner and shopping list

Whatever date you give it, the planner snaps to that week's Monday and
renders seven day cards × three slots. Filled slots link to the recipe; empty
ones show a compact add form. The shopping page reuses the same week window
and aggregates everything in one query. Ticking an item fires a `fetch()` to
a JSON route (`shopping-check`) that writes the state to the database
immediately, so ticks survive page reloads and different devices.

### 6.4 Theming and mobile

All colours live in CSS custom properties, so a theme is just a different set
of variables on `<html data-theme>`. A tiny inline script reads the saved
choice from `localStorage` before first paint, which is why there's never a
flash of the wrong theme. On phones the layout turns into an app-style shell:
a bottom tab bar, a collapsing menu, and horizontally swipeable planner
cards.

### 6.5 Cook mode and private notes

Cook mode is a `<dialog>` that shows one step at a time with a progress bar
and arrow-key navigation, which is handy when your hands are covered in
flour. Finishing the last step submits the normal cook-log action. Kitchen
notes are separate private rows keyed by user and recipe; saving is an
upsert, and submitting an empty note deletes it.

## 7. Running it

- Copy the `mealmate` folder into XAMPP's `htdocs` and start Apache + MySQL.
- Import `sql/schema.sql`, then `sql/seed.sql` (phpMyAdmin or the mysql CLI).
- If your MySQL password isn't empty, change it in `config/config.php`.
  Without Apache, `php -S localhost:8000 router.php` works too.
- Open http://localhost/mealmate/ and log in. Demo accounts:
  `admin/admin123`, `emre/password123`, `gabor/password123`.

## 8. Testing

I tested the whole flow against XAMPP's MariaDB 10.4 and PHP 8.2:
registering, logging in (right and wrong passwords), posting and editing
recipes with image uploads, rating, commenting, favourites, finishing a
recipe in cook mode, saving and clearing private notes, adding and removing
planner meals, copy-last-week and clear-week, shopping aggregation, custom
items, and ticking items off then reloading to confirm the ticks persisted in
the database. I also checked the boundaries: CSRF failures return 403,
editing someone else's recipe returns 403, and missing recipes return 404.

## 9. Wrapping up

The project ended up covering most of what a real small CRUD app needs: a
normalised fourteen-table schema, transactions where they matter,
server-side validation everywhere, and a UI that works on a phone as well as
a desktop. The biggest thing I took away is how much mileage you get out of
well-designed constraints. Most of the "smart" behaviour (one meal per slot,
no duplicate ratings, upserts everywhere) is just the database doing its job.
