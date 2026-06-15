<?php
require_once "classes/product.php";
require_once "classes/database.php";
//zoekt alle producten
$products = Product::findAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Productoverzicht</title>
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
    <h1>Overzicht van Producten</h1>
    <div class="error">
        <?php
        if (isset($_GET["error"])) {
            echo $_GET["error"];
        }
        ?>
    </div>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Naam</th>
                <th>Categorie</th>
                <th>Prijs</th>
                <th>Voorraad</th>
                <th>Aanpassen</th>
                <th>Verwijderen</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product->id; ?></td>
                    <td><?= htmlspecialchars($product->name); ?></td>
                    <td><?= !empty($product->category) ? htmlspecialchars($product->category) : 'Unknown'; ?></td>
                    <td>€ <?= number_format($product->price, 2, ',', '.'); ?></td>
                    <td><?= $product->instock; ?></td>
                    <td><a href="productEdit.php?id=<?= $product->id; ?>">Aanpassen</a></td>
                    <td>
                        <a href="productDelete.php?id=<?= $product->id; ?>"
                            onclick="return confirm('Weet je zeker dat je dit product wilt verwijderen?');">
                            Verwijderen
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>