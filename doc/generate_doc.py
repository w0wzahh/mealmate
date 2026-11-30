from docx import Document
from docx.shared import Pt, Cm, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml.ns import qn
from docx.oxml import OxmlElement

ACCENT = RGBColor(0xE4, 0x57, 0x2E)
ACCENT_HEX = "E4572E"
DARK = RGBColor(0x2D, 0x21, 0x18)
GREY = RGBColor(0x6F, 0x61, 0x56)
TINT = "FBE9E2"
WHITE = RGBColor(0xFF, 0xFF, 0xFF)

doc = Document()

for s in doc.sections:
    s.top_margin = Cm(2.0)
    s.bottom_margin = Cm(1.8)
    s.left_margin = Cm(2.2)
    s.right_margin = Cm(2.2)

normal = doc.styles["Normal"]
normal.font.name = "Calibri"
normal.font.size = Pt(11)
normal.paragraph_format.space_after = Pt(6)
normal.paragraph_format.line_spacing = 1.15

for lvl, size in ((1, 15), (2, 12.5), (3, 11.5)):
    h = doc.styles[f"Heading {lvl}"]
    h.font.name = "Calibri"
    h.font.size = Pt(size)
    h.font.color.rgb = DARK if lvl > 1 else ACCENT
    h.paragraph_format.space_before = Pt(14 if lvl == 1 else 9)
    h.paragraph_format.space_after = Pt(5)
    h.paragraph_format.keep_with_next = True

def para(text, style=None, bold=False, italic=False, size=None, color=None,
         align=None, space_after=None, space_before=None):
    p = doc.add_paragraph(style=style)
    r = p.add_run(text)
    r.bold = bold
    r.italic = italic
    if size:
        r.font.size = Pt(size)
    if color:
        r.font.color.rgb = color
    if align is not None:
        p.alignment = align
    if space_after is not None:
        p.paragraph_format.space_after = Pt(space_after)
    if space_before is not None:
        p.paragraph_format.space_before = Pt(space_before)
    return p

def rule(p, color=ACCENT_HEX, sz="14", space="6", side="bottom"):
    pPr = p._p.get_or_add_pPr()
    pBdr = OxmlElement("w:pBdr")
    edge = OxmlElement(f"w:{side}")
    edge.set(qn("w:val"), "single")
    edge.set(qn("w:sz"), sz)
    edge.set(qn("w:space"), space)
    edge.set(qn("w:color"), color)
    pBdr.append(edge)
    pPr.append(pBdr)

def shade(cell, fill):
    tcPr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:val"), "clear")
    shd.set(qn("w:fill"), fill)
    tcPr.append(shd)

def cell_margins(t, top=60, bottom=60, left=100, right=100):
    tblPr = t._tbl.tblPr
    m = OxmlElement("w:tblCellMar")
    for side, v in (("top", top), ("bottom", bottom),
                    ("left", left), ("right", right)):
        e = OxmlElement(f"w:{side}")
        e.set(qn("w:w"), str(v))
        e.set(qn("w:type"), "dxa")
        m.append(e)
    tblPr.append(m)

def h1(text):
    p = doc.add_heading(text, level=1)
    rule(p, sz="10", space="3")
    return p

def bullets(items):
    for it in items:
        p = doc.add_paragraph(style="List Bullet")
        p.add_run(it)
        p.paragraph_format.space_after = Pt(2)

def table(headers, rows, widths=None):
    t = doc.add_table(rows=1 + len(rows), cols=len(headers))
    t.style = "Table Grid"
    t.alignment = WD_TABLE_ALIGNMENT.CENTER
    cell_margins(t)
    for j, htxt in enumerate(headers):
        cell = t.rows[0].cells[j]
        cell.text = ""
        shade(cell, ACCENT_HEX)
        r = cell.paragraphs[0].add_run(htxt)
        r.bold = True
        r.font.size = Pt(10)
        r.font.color.rgb = WHITE
        cell.paragraphs[0].paragraph_format.space_after = Pt(0)
    for i, row in enumerate(rows):
        for j, v in enumerate(row):
            cell = t.rows[i + 1].cells[j]
            cell.text = ""
            if i % 2 == 1:
                shade(cell, TINT)
            r = cell.paragraphs[0].add_run(str(v))
            r.font.size = Pt(10)
            cell.paragraphs[0].paragraph_format.space_after = Pt(0)
    if widths:
        for j, w in enumerate(widths):
            for row in t.rows:
                row.cells[j].width = Cm(w)
    doc.add_paragraph().paragraph_format.space_after = Pt(0)
    return t

def add_page_field(p):
    run = p.add_run()
    f1 = OxmlElement("w:fldChar"); f1.set(qn("w:fldCharType"), "begin")
    it = OxmlElement("w:instrText"); it.set(qn("xml:space"), "preserve")
    it.text = " PAGE "
    f2 = OxmlElement("w:fldChar"); f2.set(qn("w:fldCharType"), "end")
    run._r.append(f1); run._r.append(it); run._r.append(f2)
    return run

foot = doc.sections[0].footer.paragraphs[0]
foot.alignment = WD_ALIGN_PARAGRAPH.CENTER
r = foot.add_run("MealMate · Emre Karaaslan · ZNA3O4 · page ")
r.font.size = Pt(9)
r.font.color.rgb = GREY
pr = add_page_field(foot)
pr.font.size = Pt(9)
pr.font.color.rgb = GREY
rule(foot, color="D9C4B8", sz="6", space="4", side="top")

para("MealMate", bold=True, size=34, color=ACCENT,
     align=WD_ALIGN_PARAGRAPH.CENTER, space_after=0, space_before=6)
tp = para("a recipe site that also plans your week",
          size=13, italic=True, color=DARK, align=WD_ALIGN_PARAGRAPH.CENTER, space_after=14)
rule(tp, sz="18", space="10")

table(
    ["Course", "Web Programming project documentation"],
    [
        ["Student", "Emre Karaaslan  (w0wzahh)"],
        ["Neptun code", "ZNA3O4"],
        ["Built with", "PHP 8 · MariaDB/MySQL · HTML5 · plain CSS and JS"],
        ["Links", "github.com/w0wzahh  ·  w0wzahh.link"],
    ],
    widths=[3.6, 12.6],
)

h1("1. What is MealMate?")
para(
    "MealMate is a recipe-sharing website I built for this course. The idea came "
    "from a pretty ordinary problem: I keep a list of recipes I like, but I still "
    "end up standing in front of the fridge most evenings wondering what to make. "
    "So the site does three connected things: it stores recipes with photos and "
    "step-by-step methods, it lets you lay out the coming week on a "
    "breakfast/lunch/dinner grid, and it turns that plan into a shopping list "
    "automatically."
)
para(
    "Everything is server-rendered PHP 8 talking to a MariaDB database. The "
    "front end is hand-written HTML5, CSS and JavaScript, no frameworks, as "
    "required. I wanted the site to feel like an actual product rather than a "
    "demo, so there's also theming, a mobile layout with a bottom tab bar, and "
    "a few smaller features like a step-by-step cook mode and private "
    "per-recipe notes."
)

h1("2. What it does")
para("There are two roles in the system: normal users and admins.")

doc.add_heading("2.1 Things anyone can do (no account needed)", level=2)
bullets([
    "Browse all recipes with pagination.",
    "Search by title, description or ingredient name; filter by category and "
    "difficulty; sort by newest, oldest, top rated, most viewed or quickest.",
    "Open recipe pages: photo, timings, servings, difficulty, average rating "
    "with a star breakdown, view count, ingredients, method, comments.",
    "Scale ingredient quantities from half up to 4x, print a clean recipe sheet, jump to a "
    "random recipe, see related recipes from the same category.",
    "Switch between four colour themes (Cream, Matcha, Berry, Midnight). The "
    "choice is remembered between visits.",
])

doc.add_heading("2.2 Things registered users can do", level=2)
bullets([
    "Register and log in (bcrypt passwords, session auth).",
    "Post, edit and delete their own recipes, including a photo upload and as "
    "many ingredient/step rows as needed.",
    "Rate recipes 1-5 stars (one rating per user, can be changed), comment, "
    "and delete their own comments.",
    "Save recipes as favourites and mark ones they actually cooked.",
    "Keep private notes on any recipe. Only they can see them.",
    "Profile page with their stats: recipes posted, ratings received, "
    "favourites, comments, planned meals, cooked count.",
    "Plan the week on the 7-day grid, copy last week's plan over, or clear a "
    "week entirely.",
    "Get a shopping list generated from the plan. Same ingredients are summed "
    "together and labelled with which recipes need them. Add their own items, "
    "tick things off (ticks are saved straight to the database), and copy the "
    "whole list to the clipboard.",
])

doc.add_heading("2.3 What admins can do", level=2)
bullets([
    "Dashboard with live counts and the newest users and recipes.",
    "Promote or demote users, delete accounts.",
    "Add, rename and delete categories.",
    "Edit or delete any recipe and remove any comment.",
])

h1("3. How it's built")
para(
    "The project follows a classic MVC layout. A single front controller "
    "(index.php) reads the route from .htaccess's rewrite rule, looks it up "
    "in a small route table, and calls the matching controller action. "
    "Controllers stay thin: they pull input, call a service, and render a "
    "view. Services hold the actual logic and get their repositories "
    "injected through the constructor, which keeps every SQL statement in "
    "the repository layer. Models are simple typed objects with fromArray() "
    "factories and getters, and every page renders inside one shared "
    "views/layout/layout.php shell. All actions that change data are "
    "POST-only, redirect after success (post/redirect/get), and protected "
    "by a CSRF token."
)
table(
    ["Part", "What I used"],
    [
        ["Back end", "PHP 8.2, OOP MVC (controllers, services, repositories "
                     "with interfaces, models), PDO prepared statements"],
        ["Database", "MariaDB/MySQL (utf8mb4, InnoDB, foreign keys)"],
        ["Front end", "HTML5, one hand-written CSS file using custom "
                      "properties; the four themes are just different variable sets"],
        ["JavaScript", "Vanilla JS: theme picker, custom dropdowns, mobile "
                       "nav, cook mode, servings scaler, clipboard, the "
                       "fetch() calls that save shopping ticks"],
        ["Server", "Apache via XAMPP (.htaccess rewrites), php -S via router.php"],
    ],
    widths=[3.5, 13.0],
)
para(
    "The folders map straight onto the pattern: config/ for constants and "
    "the session setup, database/Database.php for the shared PDO "
    "connection, controllers/ + services/ + repositories/ + models/ as the "
    "MVC layers, and views/ for the templates. Classes autoload by "
    "namespace, so Controllers\\RecipeController resolves to "
    "controllers/RecipeController.php without any requires. Direct web "
    "access to views/ and includes/ is blocked with .htaccess, and "
    "uploads/ has PHP execution turned off so an uploaded file can never "
    "run as code."
)

h1("4. Database")
para(
    "The schema is fourteen tables in third normal form. The part that took "
    "the most thinking was ingredient normalisation: ingredient names live in "
    "their own table, and recipes link to them through a junction table that "
    "carries the quantity, unit and an optional note. That way “egg” exists once "
    "and gets reused by every recipe. The same junction pattern covers "
    "ratings, favourites and cook marks, all with composite primary keys so "
    "duplicates are impossible at the database level."
)
table(
    ["Table", "What it's for"],
    [
        ["users", "username, email, password_hash, role (user/admin)"],
        ["categories", "recipe categories, managed by admins"],
        ["recipes", "title, description, image, times, servings, difficulty, "
                    "view count; FK to users and categories"],
        ["ingredients", "unique ingredient names shared by all recipes"],
        ["recipe_ingredients", "recipe ↔ ingredient with quantity, unit, note"],
        ["recipe_steps", "the method, one row per step with a step number"],
        ["ratings", "user ↔ recipe, 1-5 stars (composite PK)"],
        ["comments", "comment text with author and timestamp"],
        ["favorites", "user ↔ recipe saved items (composite PK)"],
        ["cooks", "user ↔ recipe “I made this” marks (composite PK)"],
        ["meal_plans", "user + date + slot (breakfast/lunch/dinner) → recipe"],
        ["shopping_checks", "which generated items each user ticked, per week"],
        ["shopping_items", "hand-added items per user and week"],
        ["recipe_notes", "a private note per user per recipe"],
    ],
    widths=[4.4, 12.1],
)
para(
    "Two details worth mentioning: meal_plans has a UNIQUE key on "
    "(user_id, plan_date, slot), so adding a meal to an occupied slot is just "
    "an INSERT ... ON DUPLICATE KEY UPDATE, so replacing the meal is automatic "
    "and needs no extra code, and the same upsert makes copy-last-week a "
    "single INSERT ... SELECT. And the shopping list is one query: join plans "
    "to ingredients and GROUP BY name + unit with SUM(quantity)."
)

h1("5. Security")
bullets([
    "SQL injection: every single query uses prepared statements with bound "
    "parameters, so user input is never concatenated into SQL.",
    "Passwords: bcrypt via password_hash() / password_verify(); the session "
    "id is regenerated on login.",
    "XSS: all output goes through one escaping helper (htmlspecialchars with "
    "ENT_QUOTES).",
    "CSRF: every form and the fetch() endpoint send a per-session token, "
    "checked with hash_equals(). Failed checks get a 403.",
    "Uploads: only JPG/PNG/WebP/GIF, verified by mime_content_type() rather "
    "than trusting the client, 3 MB cap, random filenames, and PHP execution "
    "disabled in the upload folder.",
    "Authorisation: ownership checks on edit/delete, a require_admin() guard "
    "on every admin page.",
])

h1("6. Interesting implementation bits")

doc.add_heading("6.1 The recipe form", level=2)
para(
    "Ingredients are submitted as parallel arrays (ing_qty[], ing_unit[], "
    "ing_name[], …). On save, each name goes through a find-or-create inside a "
    "transaction: look it up in the ingredients table, insert it only if it's "
    "new. That keeps the ingredient dictionary clean while still letting "
    "people type whatever they want. A <datalist> suggests existing names to "
    "encourage reuse."
)

doc.add_heading("6.2 Star rating without JavaScript", level=2)
para(
    "The rating widget is five radio buttons laid out in reverse order, so "
    "the CSS ~ sibling selector paints every star up to the one you're "
    "hovering, no JS involved. Next to it, a GROUP BY stars query feeds the "
    "5→1 bar chart showing how ratings are distributed."
)

doc.add_heading("6.3 Planner and shopping list", level=2)
para(
    "Whatever date you give it, the planner snaps to that week's Monday and "
    "renders seven day cards × three slots. Filled slots link to the recipe; "
    "empty ones show a compact add form. The shopping page reuses the same "
    "week window and aggregates everything in one query. Ticking an item "
    "fires a fetch() to a JSON route (shopping-check) that "
    "writes the state to the database immediately, so ticks survive page "
    "reloads and different devices."
)

doc.add_heading("6.4 Theming and mobile", level=2)
para(
    "All colours live in CSS custom properties, so a theme is just a "
    "different set of variables on <html data-theme>. A tiny inline script "
    "reads the saved choice from localStorage before first paint, which is "
    "why there's never a flash of the wrong theme. On phones the layout turns "
    "into an app-style shell: a bottom tab bar, a collapsing menu, and "
    "horizontally swipeable planner cards."
)

doc.add_heading("6.5 Cook mode and private notes", level=2)
para(
    "Cook mode is a <dialog> that shows one step at a time with a progress "
    "bar and arrow-key navigation, which is handy when your hands are covered in "
    "flour. Finishing the last step submits the normal cook-log action. "
    "Kitchen notes are separate private rows keyed by user and recipe; saving "
    "is an upsert, and submitting an empty note deletes it."
)

h1("7. Running it")
bullets([
    "Copy the mealmate folder into XAMPP's htdocs and start Apache + MySQL.",
    "Import sql/schema.sql, then sql/seed.sql (phpMyAdmin or the mysql CLI).",
    "If your MySQL password isn't empty, change it in config/config.php. "
    "Without Apache, php -S localhost:8000 router.php works too.",
    "Open http://localhost/mealmate/ and log in. Demo accounts: admin/admin123, "
    "emre/password123, gabor/password123.",
])

h1("8. Testing")
para(
    "I tested the whole flow against XAMPP's MariaDB 10.4 and PHP 8.2: "
    "registering, logging in (right and wrong passwords), posting and editing "
    "recipes with image uploads, rating, commenting, favourites, finishing a "
    "recipe in cook mode, saving and clearing private notes, adding and "
    "removing planner meals, copy-last-week and clear-week, shopping "
    "aggregation, custom items, and ticking items off then reloading to "
    "confirm the ticks persisted in the database. I also checked the "
    "boundaries too: CSRF failures return 403, editing someone else's recipe "
    "returns 403, and missing recipes return 404."
)

h1("9. Wrapping up")
para(
    "The project ended up covering most of what a real small CRUD app needs: "
    "a normalised fourteen-table schema, transactions where they matter, "
    "server-side validation everywhere, and a UI that works on a phone as "
    "well as a desktop. The biggest thing I took away is how much mileage you "
    "get out of well-designed constraints. Most of the “smart” behaviour "
    "(one meal per slot, no duplicate ratings, upserts everywhere) is just "
    "the database doing its job."
)

doc.save(r"C:\Users\LENOVO\Desktop\Games_&_OTHER_Misc\Webprogramming proj\ZNA3O4_MealMate_Documentation.docx")
print("saved")
