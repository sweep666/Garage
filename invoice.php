<?php
require_once 'classes/Database.php';
require_once 'classes/Order.php';
require_once 'classes/OrderLine.php';
require_once 'classes/Product.php';
require_once 'classes/Customer.php';
//checkt voor id in de zoekbalk
if (!isset($_GET['id'])) {
    echo "Geen bestelling geselecteerd.";
    exit;
}
//zoekt order id en daarna zoekt de order
$order_id = intval($_GET['id']);
$order = Order::find($order_id);
//als er geen order is foutmelding
if (!$order) {
    echo "Bestelling niet gevonden.";
    exit;
}
//zoek customer
$customer = Customer::find($order->customer_id);
//als er geen customer is dan foutmelding
if (!$customer) {
    echo "Klant niet gevonden.";
    exit;
}
//zoekt orderid
$orderLines = OrderLine::findByOrderId($order_id);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8" />
    <title>Factuur voor bestelling #<?= htmlspecialchars($order->id); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar">
        <a href="index.php">Klanten</a>
        <a href="products.php">Producten</a>
        <a href="productAdd.php">Product Toevoegen</a>
        <a href="orders.php">Bestellingen</a>
        <div class="image">
            <img src="images/auto-monteur-vectorillustratie-monochrome-schedel-gekruiste-moersleutels-bouwen-en-repareren-tekst-autoservice-of-garageconcept-voor-emblemen-of-labelsjablonen_74855-12115.avif" alt="LogoGarage" width="75" height="75">
        </div>
    </nav>
    <h1>Factuur</h1>
    <div class="error">
        <?php
        if (isset($_GET["error"])) {
            echo $_GET["error"];
        }
        ?>
    </div>

    <h2>Klantgegevens</h2>
    <div class="customer-info">
        <p><strong>Naam:</strong> <?= htmlspecialchars($customer->firstname . " "  . $customer->lastname); ?></p>
        <p><strong>Adres:</strong> <?= htmlspecialchars($customer->address); ?></p>
        <p><strong>Postcode / Stad:</strong> <?= htmlspecialchars($customer->zipcode . ' ' . $customer->city); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($customer->email); ?></p>
    </div>
    <br>
    <h2>Bestelling Details</h2>
    <p>
        <strong>Klantnummer: </strong> <?= htmlspecialchars($customer->id); ?><br />
        <strong>Ordernummer: </strong><?= htmlspecialchars($order->id); ?><br />
        <strong>Besteldatum:</strong> <?= htmlspecialchars($order->date); ?>
    </p>
    <br>
    <h2>Bestelde producten</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Prijs per stuk</th>
                <th>Aantal</th>
                <th>Totaal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            //informatie van alle benodigde variabelen
            $grandTotalExBTW = 0;
            foreach ($orderLines as $line):
                $product = Product::find(intval($line->product_id));
                if (!$product) continue;
                $lineTotal = $product->price * $line->quantity;
                $grandTotalExBTW += $lineTotal;
                $bedragBTW = $grandTotalExBTW * 0.21;
                $grandTotal = $grandTotalExBTW + $bedragBTW;
                $date = new DateTime($order->date);
                $date->modify('+30 days');
                $uitersteBetaalDatum = htmlspecialchars($date->format('Y-m-d'));
            ?>
                <tr>
                    <td><?= htmlspecialchars($product->name); ?></td>
                    <td>€ <?= number_format($product->price, 2, ',', '.'); ?></td>
                    <td><?= $line->quantity; ?></td>
                    <td>€ <?= number_format($lineTotal, 2, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tr>
            <td colspan="3" class="total">Totaal exclusief BTW</td>
            <td class="total">€ <?= number_format($grandTotalExBTW, 2, ',', '.'); ?></td>
        </tr>
        <td colspan="3">21% BTW</td>
        <td>€ <?= number_format($bedragBTW, 2, ',', '.'); ?>
            <tr>
                <td colspan="3" class="total">Totaal</td>
                <td class="total">€ <?= number_format($grandTotal, 2, ',', '.'); ?></td>
            </tr>
    </table>
    <br>
    <h2>Betaalgegevens</h2>
    <p><?= $order->paid ? 'U heeft dit bedrag al betaald!' : 'U heeft dit bedrag nog niet betaald. Wij verzoeken u vriendelijk het totaalbedrag voor ' . $uitersteBetaalDatum . ' te betalen'; ?>
    <p>

</body>

</html>