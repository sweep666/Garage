<?php
require_once 'classes/product.php';
require_once 'classes/database.php';
//als er op de button gedrukt word dan maak hij een nieuw product
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product = new Product();
    $product->name = $_POST["name"];
    $product->category = $_POST["category"];
    $product->price = $_POST["price"];
    $product->instock = $_POST["instock"];
    $product->add();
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

    <h1>Product Toevoegen</h1>
    
    <div class="error">
        <?php
        if (isset($_GET["error"])) {
            echo $_GET["error"];
        }
        ?>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <label>Naam:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Categorie:</label><br>
        <input type="text" name="category"><br><br>

        <label>Prijs:</label><br>
        €<input type="price" step="0.01" name="price" required><br><br>

        <label>Op voorraad:</label><br>
        <input type="number" name="instock" required><br><br>
        <input type="submit" value="Opslaan">
    </form>
</body>

</html>