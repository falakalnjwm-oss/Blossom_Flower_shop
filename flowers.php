<?php
require_once __DIR__ . "/config/database.php";

try {
    $stmt = $pdo->query(
        "SELECT id, name, description, category, price,
                image_path, stock
         FROM products
         ORDER BY id ASC"
    );

    $products = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    $products = [];
    $dbError = "Unable to load products.";
}

$singleFlowers = [];
$bouquets = [];

foreach ($products as $product) {
    if ($product["category"] === "Single Flower") {
        $singleFlowers[] = $product;
    } else {
        $bouquets[] = $product;
    }
}

function showProducts($items) {

    if (empty($items)) {
        echo '<tr><td colspan="4">No products available.</td></tr>';
        return;
    }

    foreach ($items as $product) {
        $name = htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8");
        $description = htmlspecialchars($product["description"] ?? "", ENT_QUOTES, "UTF-8");
        $image = htmlspecialchars($product["image_path"] ?? "", ENT_QUOTES, "UTF-8");
        $category = htmlspecialchars($product["category"], ENT_QUOTES, "UTF-8");
        $price = number_format((float)$product["price"], 2);

        echo "<tr class='product-row'
                  data-name='{$name}'
                  data-category='{$category}'>";

        echo "<td><img class='flower-image'
                  src='{$image}' alt='{$name}'></td>";

        echo "<td>{$name}</td>";
        echo "<td>{$description}</td>";
        echo "<td>{$price} SAR</td>";

        echo "</tr>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Blossom - Flowers</title>
    <link rel="stylesheet" href="style.css">
</head>

<body id="flowers-page">

<header class="header">
    <h1 id="logo">Blossom</h1>

    <nav class="navbar">
        <a class="nav-link" href="Index.html">Home</a>
        <a class="nav-link" href="flowers.php">Flowers</a>
        <a class="nav-link" href="account.php">Account</a>
        <a class="nav-link" href="order.php">Order</a>
        <a class="nav-link" href="about.html">About</a>
    </nav>
</header>

<section class="section">

    <h2 class="section-title">Our Flowers</h2>

    <?php if (isset($dbError)): ?>
        <p class="error">
            <?= htmlspecialchars($dbError) ?>
        </p>
    <?php endif; ?>

    <label for="flower-search">Search:</label>

    <input class="input-field"
           type="text"
           id="flower-search"
           placeholder="Search for a flower">

    <br><br>

    <label for="flower-filter">Show:</label>

    <select id="flower-filter">
        <option value="all">All Flowers</option>
        <option value="single">Single Flowers</option>
        <option value="bouquets">Flower Bouquets</option>
    </select>

</section>

<section id="single-flowers" class="section">

    <h2 class="section-title">Single Flowers</h2>

    <table class="flower-table" border="1">

        <tr>
            <th>Image</th>
            <th>Flower</th>
            <th>Description</th>
            <th>Price</th>
        </tr>

        <?php showProducts($singleFlowers); ?>

    </table>

</section>

<section id="bouquets" class="section">

    <h2 class="section-title">Flower Bouquets</h2>

    <table class="flower-table" border="1">

        <tr>
            <th>Image</th>
            <th>Bouquet</th>
            <th>Description</th>
            <th>Price</th>
        </tr>

        <?php showProducts($bouquets); ?>

    </table>

</section>

<footer class="footer">
    <p>© 2026 Blossom Flower Shop</p>
</footer>

<script>

const flowerSearch = document.getElementById("flower-search");
const flowerFilter = document.getElementById("flower-filter");

const singleSection = document.getElementById("single-flowers");
const bouquetSection = document.getElementById("bouquets");

function filterFlowers() {

    const searchText = flowerSearch.value.toLowerCase();
    const selectedFilter = flowerFilter.value;

    singleSection.style.display =
        selectedFilter === "bouquets" ? "none" : "block";

    bouquetSection.style.display =
        selectedFilter === "single" ? "none" : "block";

    const rows = document.querySelectorAll(".product-row");

    rows.forEach(function(row) {

        const name = row.dataset.name.toLowerCase();
        const category = row.dataset.category;

        const matchesSearch = name.includes(searchText);

        const matchesCategory =
            selectedFilter === "all" ||
            (selectedFilter === "single" && category === "Single Flower") ||
            (selectedFilter === "bouquets" && category === "Bouquet");

        row.style.display =
            matchesSearch && matchesCategory ? "" : "none";

    });

}

flowerSearch.addEventListener("input", filterFlowers);
flowerFilter.addEventListener("change", filterFlowers);

</script>

</body>
</html>