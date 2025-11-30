<?php
// drinks.php — list page

// ---------------------------------------------------------
// Configuration
// ---------------------------------------------------------
$categoriesFile  = __DIR__ . '/data/categories.yaml';
$drinksDirectory = __DIR__ . '/data/drinks';

// ---------------------------------------------------------
// Helper: ensure yaml extension
// ---------------------------------------------------------
require __DIR__ . '/vendor/autoload.php';
use Symfony\Component\Yaml\Yaml;

// ---------------------------------------------------------
// Load categories
// ---------------------------------------------------------
$rawCategories = Yaml::parseFile($categoriesFile);
if (!is_array($rawCategories)) {
    $rawCategories = [];
}

// Build a tree structure: categoriesById and top-level IDs
$categoriesById = [];
foreach ($rawCategories['categories'] as $cat) {
    if (!isset($cat['id'])) {
        continue;
    }
    $id = $cat['id'];
    $categoriesById[$id] = [
        'id'        => $id,
        'name'      => $cat['name']      ?? ('Category ' . $id),
        'parent_id' => $cat['parent_id'] ?? null,
        'children'  => [],
    ];
}

$topLevelCategoryIds = [];
foreach ($categoriesById as $id => &$cat) {
    $parentId = $cat['parent_id'];
    if ($parentId !== null && isset($categoriesById[$parentId])) {
        $categoriesById[$parentId]['children'][] = $id;
    } else {
        $topLevelCategoryIds[] = $id;
    }
}
unset($cat); // break reference

// ---------------------------------------------------------
// Load drinks
// ---------------------------------------------------------
$drinksByCategory = [];
$uncategorizedDrinks = [];

if (is_dir($drinksDirectory)) {
    foreach (glob($drinksDirectory . '/*.yaml') as $drinkFile) {
        $drink = Yaml::parseFile($drinkFile);
        if (!is_array($drink) || !isset($drink['name'])) {
            continue;
        }

        // Filter: only show available & active drinks (if flags exist)
        if (isset($drink['is_available']) && !$drink['is_available']) {
            continue;
        }
        if (isset($drink['is_hidden']) && $drink['is_hidden']) {
            continue;
        }
        if (isset($drink['for_guests']) && !$drink['for_guests']) {
            continue;
        }

        $categoryId = $drink['category_id'] ?? null;
        if ($categoryId !== null && isset($categoriesById[$categoryId])) {
            if (!isset($drinksByCategory[$categoryId])) {
                $drinksByCategory[$categoryId] = [];
            }
            $drinksByCategory[$categoryId][] = $drink;
        } else {
            // Keep track of drinks without valid category (optional)
            $uncategorizedDrinks[] = $drink;
        }
    }
}

// ---------------------------------------------------------
// Helpers for rendering
// ---------------------------------------------------------

/**
 * Returns true if this category or any of its descendants has at least one drink.
 */
function categoryHasDrinks(array $category, array $categoriesById, array $drinksByCategory): bool
{
    $id = $category['id'];

    if (!empty($drinksByCategory[$id] ?? [])) {
        return true;
    }

    foreach ($category['children'] as $childId) {
        if (!isset($categoriesById[$childId])) {
            continue;
        }
        if (categoryHasDrinks($categoriesById[$childId], $categoriesById, $drinksByCategory)) {
            return true;
        }
    }

    return false;
}

/**
 * Capitalize the first character of a drink name,
 * supporting accented and multibyte characters.
 */
function capitalize_name(string $name): string {
    // Normalize spacing
    $name = trim($name);

    // Get first character and capitalize it
    $first = mb_substr($name, 0, 1, 'UTF-8');
    $rest  = mb_substr($name, 1, null, 'UTF-8');

    return mb_strtoupper($first, 'UTF-8') . $rest;
}

/**
 * Recursively prints a category heading and its drinks, then its children.
 * $level controls the heading level: 1 -> <h1>, 2 -> <h2>, etc.
 */
function printCategory(
    array $category,
    array $categoriesById,
    array $drinksByCategory,
    int $level = 1
): void {
    $id = $category['id'];

    // Decide which heading to use (max h6)
    $headingLevel = max(1, min(6, $level));
    $tag = 'h' . $headingLevel;

    echo '<' . $tag . '>' . htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') . '</' . $tag . '>' . PHP_EOL;

    // Drinks directly in this category
    if (!empty($drinksByCategory[$id] ?? [])) {
        foreach ($drinksByCategory[$id] as $drink) {
            echo htmlspecialchars(capitalize_name($drink['name']), ENT_QUOTES, 'UTF-8') . "<br>" . PHP_EOL;
        }
        echo PHP_EOL;
    }

    // Children categories
    foreach ($category['children'] as $childId) {
        if (!isset($categoriesById[$childId])) {
            continue;
        }
        $child = $categoriesById[$childId];
        if (!categoryHasDrinks($child, $categoriesById, $drinksByCategory)) {
            // Don't show the category if no drinks are to be displayed.
            continue;
        }
        printCategory($child, $categoriesById, $drinksByCategory, $level + 1);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carte des boissons</title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.5;
            max-width: 60rem;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        /* Titles */
        .title {
            font-size: calc(1.1 * var(--h1-size, 2em)); /* 10% bigger than h1 */
            text-align: center;
            font-weight: bold; /* optional */
        }
        h1, h2, h3, h4 {
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }
        h1 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 0.25rem;
        }

        /* Menu ornament */
        .menu-ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1.5rem 0;       /* space above/below the ornament */
        }

        .menu-ornament::before,
        .menu-ornament::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);  /* line color */
        }

        .menu-ornament-symbol {
            margin: 0 0.75rem;     /* space between symbol and lines */
            font-size: 0.9rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.3);
        }
        /* Optional: tweak for dark background */
            .dark .menu-ornament::before,
            .dark .menu-ornament::after {
            border-bottom-color: rgba(255, 255, 255, 0.3);
        }
        .dark .menu-ornament-symbol {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Menu ornament 2 */
        .menu-ornament-curly {
            display: flex;
            justify-content: center;
            margin: 2rem 0;
            position: relative;
            height: 1.5em;          /* adjust ornament height */
        }

        .menu-ornament-curly::before {
            content: "{";
            font-size: 12rem;        /* controls thickness of the brace */
            font-weight: 100;
            line-height: 0;
            display: inline-block;
            transform: rotate(90deg) scaleX(0.2);  
            color: rgba(255, 255, 255, 0.3);            /* ornament color */
        }

        .menu-ornament-curly2 {
            display: flex;
            justify-content: center;
            margin: 2rem 0;
            position: relative;
            height: 1.5em;          /* adjust ornament height */
        }

        .menu-ornament-curly2::before {
            content: "}";
            font-size: 12rem;        /* controls thickness of the brace */
            font-weight: 100;
            line-height: 0;
            display: inline-block;
            transform: rotate(90deg) scaleX(0.2) translate(-20rem);  
            color: rgba(255, 255, 255, 0.3);            /* ornament color */
        }

        /* Back to top */
        .back-to-top {
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            padding: 0.6rem 1rem;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 999px;
            font-size: 0.9rem;
            opacity: 0.8;
            transition: opacity 0.2s, transform 0.2s;
        }

        .back-to-top:hover {
            opacity: 1;
            transform: translateY(-2px);
        }

        /* --- Added for automatic dark / light mode --- */
        :root {
            color-scheme: light dark;
        }
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #111111;
                color: #f5f5f5;
            }
            h1 {
                border-bottom-color: #444444;
            }
        }
        @media (prefers-color-scheme: light) {
            body {
                background-color: #ffffff;
                color: #111111;
            }
            h1 {
                border-bottom-color: #cccccc; /* matches original appearance */
            }
        }
    </style>
</head>
<body id="top">

    <div class="title">Carte des boissons</div>

    <!-- Menu ornament -->
    <div class="menu-ornament">
        <span class="menu-ornament-symbol">✦</span>
    </div>

    <!-- Menu ornament 2 -->
    <div class="menu-ornament-curly"></div>
    <div class="menu-ornament-curly2"></div>


    <?php
    // Render category tree (only categories with drinks)
    foreach ($topLevelCategoryIds as $catId) {
        if (!isset($categoriesById[$catId])) {
            continue;
        }
        $category = $categoriesById[$catId];
        if (!categoryHasDrinks($category, $categoriesById, $drinksByCategory)) {
            // Don't show the category if no drinks are to be displayed.
            continue;
        }
        printCategory($category, $categoriesById, $drinksByCategory, 1);
    }

    // Optionally show uncategorized drinks at the end
    if (!empty($uncategorizedDrinks)) {
        echo '<h1>Other</h1>' . PHP_EOL;
        foreach ($uncategorizedDrinks as $drink) {
            echo htmlspecialchars(capitalize_name($drink['name']), ENT_QUOTES, 'UTF-8') . "<br>" . PHP_EOL;
        }
    }
    ?>

    <!-- Tap or click me 5 times -->
    <h3 id="secret-area">Pied de page</h3>
    Eau entre chaque boisson incluse.
    <h3 id="another-secret-area"></h3>



    <a href="#top" class="back-to-top">↑</a>

    <!-- Load audio files -->
    <audio id="beep" src="audio/sound.mp3" preload="auto"></audio>
    <audio id="plouf" src="audio/sound.mp3" preload="auto"></audio>

    <!-- Audio triggers -->
    <script>
    function attachFiveClickTriggers(config) {
    config.forEach(({ elementId, soundId }) => {
        const el = document.getElementById(elementId);
        const sound = document.getElementById(soundId);

        if (!el || !sound) return;

        let count = 0;
        let timer;

        el.addEventListener("click", () => {
        count++;

        clearTimeout(timer);

        if (count === 5) {
            sound.currentTime = 0;
            sound.play();
            count = 0;
            return;
        }

        timer = setTimeout(() => (count = 0), 1200);
        });
    });
    }

    // Initialize once the page has loaded
    document.addEventListener("DOMContentLoaded", () => {
    attachFiveClickTriggers([
        { elementId: "secret-area",          soundId: "beep" },
        { elementId: "another-secret-area", soundId: "plouf" }
    ]);
    });
    </script>

</body>
</html>
