<?php
require_once "classes/customer.php";
require_once "classes/Database.php";
//zoekt alle customers
$customers = customer::findAll();
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Garage Project</title>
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
    <h1>Overzicht van Klanten</h1>
    <div class="error">
        <?php
        //geeft weer als er iets fout gaat
        if (isset($_GET["error"])) {
            echo $_GET["error"];
        }
        ?>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Voornaam</th>
                <th>Achternaam</th>
                <th>Adres</th>
                <th>Postcode</th>
                <th>Woonplaats</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): //voor elke customer maak een tabel rij aan?>
                <tr>
                    <td><?= htmlspecialchars($customer->id); ?></td>
                    <td><?= htmlspecialchars($customer->firstname); ?></td>
                    <td><?= htmlspecialchars($customer->lastname); ?></td>
                    <td><?= htmlspecialchars($customer->address); ?></td>
                    <td><?= htmlspecialchars($customer->zipcode); ?></td>
                    <td><?= htmlspecialchars($customer->city); ?></td>
                    <td><?= htmlspecialchars($customer->email); ?></td>
                </tr>
            <?php endforeach; // eindicht Foreach?>
        </tbody>
    </table>

</body>

</html>