<?php
require_once "classes/order.php";
require_once "classes/database.php";
//zoekt alle orders
$orders = Order::findAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Bestellingsoverzicht</title>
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


    <h1>Overzicht van Bestellingen</h1>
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
                <th>Klant ID</th>
                <th>Datum</th>
                <th>Betaald</th>
                <th>Factuur</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): //geeft alle orders weer?>
                <tr>
                    <td><?= $order->id; ?></td>
                    <td><?= $order->customer_id; ?></td>
                    <td><?= htmlspecialchars($order->date); ?></td>
                    <td><?= $order->paid ? 'Ja' : 'Nee'; ?></td>
                    <td><a href="invoice.php?id=<?= $order->id; ?>">Ga naar factuur</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>