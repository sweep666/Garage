<?php
require_once 'classes/product.php';
require_once 'classes/database.php';
//zoekt id uit de zoekbalk als het er niet is dan foutmelding
if (!isset($_GET['id'])) {
    echo "Geen product-ID opgegeven.";
    exit;
}

$id = intval($_GET['id']);
$product = Product::find($id);

if (!$product) {
    echo "Product niet gevonden.";
    exit;
}
//als op knop gedrukt wordt dan update hij het geselecteerde product
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product->name = $_POST["name"];
    $product->category = $_POST["category"];
    $product->price = $_POST["price"];
    $product->instock = $_POST["instock"];
    $product->update();
    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Product Bewerken</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar">
        <a href="index.php">Klanten</a>
        <a href="products.php">Producten</a>
        <a href="productAdd.php">Product Toevoegen</a>
        <a href="orders.php">Bestellingen</a>
        <div class="image">
            <img src="images/auto-monteur-vectorillustratie-monochrome-schedel-gekruiste-moersleutels-bouwen-en-repareren-tekst-autoservice-of-garageconcept-voor-emblemen-of-labelsjablonen_74855-12115.avif" alt="LogoGarage" width="50" height="50">
        </div>
    </nav>
    <h1>Product Bewerken</h1>
    <div class="error">
        <?php
        if (isset($_GET["error"])) {
            echo $_GET["error"];
        }
        ?>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <label>Naam:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product->name) ?>" required><br><br>

        <label>Categorie:</label><br>
        <input type="text" name="category" value="<?= htmlspecialchars($product->category) ?>"><br><br>

        <label>Prijs:</label><br>
        €<input type="price" step="0.01" name="price" value="<?= htmlspecialchars(number_format($product->price, 2, '.', '')) ?>" required><br><br>


        <label>Op voorraad:</label><br>
        <input type="number" name="instock" value="<?= htmlspecialchars($product->instock) ?>" required><br><br>
        <input type="submit" value="Opslaan">
    </form>
</body>

</html>