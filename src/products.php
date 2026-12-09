<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Array de productes amb l'ampliació de l'estoc
$products = [
    [
        "id" => 1,
        "name" => "Monitor",
        "category" => "Hardware",
        "price" => 189,
        "stock" => 5
    ],
    [
        "id" => 2,
        "name" => "Teclat",
        "category" => "Perifèrics",
        "price" => 49,
        "stock" => 12
    ],
    [
        "id" => 3,
        "name" => "Ratolí",
        "category" => "Perifèrics",
        "price" => 29,
        "stock" => 0
    ],
    [
        "id" => 4,
        "name" => "Webcam",
        "category" => "Perifèrics",
        "price" => 89,
        "stock" => 3
    ],
    [
        "id" => 5,
        "name" => "Impressora 3D",
        "category" => "Hardware",
        "price" => 250,
        "stock" => 2
    ],
    [
        "id" => 6,
        "name" => "Disc Dur SSD 1TB",
        "category" => "Hardware",
        "price" => 80,
        "stock" => 15
    ],
    [
        "id" => 7,
        "name" => "Suport per a monitor",
        "category" => "Accessoris",
        "price" => 35,
        "stock" => 20
    ]
];

// Funció amb els límits modificats (Pàs 16)
function priceLabel($price) {
    if ($price < 75) {
        return "Producte econòmic";
    }
    elseif ($price <= 200) {
        return "Preu mitjà";
    }
    else {
        return "Producte premium";
    }
}

// Filtres GET per categoria i preu màxim
$category = "";
if (isset($_GET["category"])) {
    $category = $_GET["category"];
}

$maxPrice = null;
if (isset($_GET["maxPrice"])) {
    $maxPrice = $_GET["maxPrice"];
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Catàleg PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Catàleg de productes</h1>
        <nav>
            <a href="products.php">Tots els productes</a>
            <a href="products.php?category=Hardware">Hardware</a>
            <a href="products.php?category=Perif%C3%A8rics">Perifèrics</a>
            <a href="products.php?category=Accessoris">Accessoris</a>
        </nav>
    </header>

    <main class="cataleg">
        <?php foreach ($products as $product): ?>
            <?php 
            $compleixCategoria = ($category === "" || $product["category"] === $category);
            $compleixPreu = ($maxPrice === null || $product["price"] <= $maxPrice);
            ?>

            <?php if ($compleixCategoria && $compleixPreu): ?>
                <article class="targeta">
                    <h2><?= htmlspecialchars($product["name"]) ?></h2>
                    <p class="categoria">Categoria: <?= htmlspecialchars($product["category"]) ?></p>
                    <p class="preu">Preu: <?= $product["price"] ?> €</p>
                    <p class="etiqueta"><?= priceLabel($product["price"]) ?></p>
                    
                    <?php if ($product["stock"] > 0): ?>
                        <p class="estoc-ok">En estoc: <?= $product["stock"] ?></p>
                    <?php else: ?>
                        <p class="estoc-esgotat">Producte esgotat</p>
                    <?php endif; ?>
                </article>
            <?php endif; ?>
        <?php endforeach; ?>
    </main>
</body>
</html>