I want to create a webpage, where Carte des boissons are listed. 

My choices :
- Tech stack
  - HTML + CSS
  - Backend: PHP
  - Database : YAML
  - php extension for YAML I/O (installed with `sudo pecl install yaml`)

- Data model
  - categories : YAML (a single file)
    - id
    - name (e.g. “Hard”, “Wine”)
    - parent_id (nullable; NULL for top-level, or another category’s id for subcategories like “Gin” under “Hard”)
  - drinks : YAML (one file per entry)
    - id
    - name
    - category_id (FK → categories)
    - description (optional)
    - localisation
    - abv (alcohol by volume, optional)
    - thumbnail_path (nullable; for list page later)
    - image_path (nullable; full picture for detail page later)
    - maybe is_active (to hide items without deleting)
    - tags
    - is_available
    - is_cooled

- Pages / routes
  - Detail page (public)
    - URL: /drink.php?id=123
    - Shows: Name, Category & subcategory, Description, ABV
    - Actions (require password): edit, delete
  - List page (public) : one page to list all drinks (I leave list page for categories for later)
    - URL: /drinks
  - Edit page (public page, but submission of changes with password)
    - shows a TextField with the YAML of the entry, 
    - shows a PasswordField for authenticating the admin,
    - displays a Submit button

Don't show the category if no drinks are to be displayed.

Each entry is a hyperlink to its detail page.

The list page shows a list a available drink grouped by category. Do not show the properties of each entry. Example:
```html
<h1>Wine</h1>
<h2>White wine</h2>
Château de Meursault - Premier Cru
Domaine De Grangeneuve - Cuvée V

<h2>Red wine</h2>
Caramany - Cuvée Prestige
Caramany - Y

<h2>Vin de liqueur</h2>
Pinneau des Charentes

<h1>Hard</h1>
Chartreuse
Gin - Drilling
Liqueur de lavande
Ricard
Vodka
Schnaps

<h2>Whisky</h2>
Glenmorangie - Single Malt Scotch Whisky
Glenmorangie - 12 ans

<h2>Apéritif</h2>
Suze
Vermouth - Helmut

<h1>Soft</h1>
Limonade au concombre
Eau tonique
Lait
Eau pétillante
```

Write the php file for the list page.
