<?php
// drinks.php — list page

// ---------------------------------------------------------
// Configuration
// ---------------------------------------------------------
$categoriesFile  = __DIR__ . '/data/categories.yaml';
$drinksDirectory = __DIR__ . '/data/drinks';
// $drinksDirectory = __DIR__ . '/data/sarah_drinks';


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
        if (basename(__FILE__) === "index.php") {
            if (isset($drink['for_guests']) && !$drink['for_guests']) {
                continue;
            }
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
 * Convert string to kebab case
 */
function toKebabCase(string $string): string
{
    // Replace accented characters explicitly
    $replacements = [
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'à' => 'a', 'â' => 'a', 'ä' => 'a',
        'î' => 'i', 'ï' => 'i',
        'ô' => 'o', 'ö' => 'o',
        'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c',
        'É' => 'e', 'È' => 'e', 'Ê' => 'e', 'Ë' => 'e',
        'À' => 'a', 'Â' => 'a', 'Ä' => 'a',
        'Î' => 'i', 'Ï' => 'i',
        'Ô' => 'o', 'Ö' => 'o',
        'Ù' => 'u', 'Û' => 'u', 'Ü' => 'u',
        'Ç' => 'c',
    ];

    $string = strtr($string, $replacements);

    // Replace everything non-alphanumeric with hyphens
    $string = preg_replace('/[^a-zA-Z0-9]+/', '-', $string);

    // Trim hyphens at start or end
    $string = trim($string, '-');

    // 4. Convert to lowercase
    return strtolower($string);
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
    $title = htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8');
    $idTag = toKebabCase($title);

    echo '<' . $tag . ' id="' . $idTag . '">' . $title . '</' . $tag . '>' . PHP_EOL;

    // Drinks directly in this category
    if (!empty($drinksByCategory[$id] ?? [])) {
        foreach ($drinksByCategory[$id] as $drink) {
            $prefix = (isset($drink['for_guests']) && !$drink['for_guests']) ? '✴︎ ' : '';
            echo htmlspecialchars($prefix . capitalize_name($drink['name']), ENT_QUOTES, 'UTF-8') . "<br>" . PHP_EOL;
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
    <link rel="icon" href="favemoji.svg" type="image/svg+xml">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="title">Carte des boissons</div>

    <!-- Menu ornament -->
    <div class="menu-ornament">
        <span class="menu-ornament-symbol">✦✦✦</span>
    </div>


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

    <br><br>
    <hr style="height: 0px; color: rgba(255, 255, 255, 0.3);">
    <p style="font-style: italic;">Eau entre chaque boisson incluse.</p>

    <!-- Back to top -->
    <a href="#" class="back-to-top">↑</a>

    <!-- Tap or click me 5 times -->
    <h3 id="secret-area"></h3>
    <h3 id="another-secret-area"></h3>

    <!-- Load audio files -->
    <audio id="beep" src="data/audio/sound.mp3" preload="auto"></audio>
    <audio id="plouf" src="data/audio/sound.mp3" preload="auto"></audio>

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
