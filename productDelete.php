<?php
require_once "classes/product.php";
require_once "classes/Database.php";
//zoekt id
$product = Product::find($_GET["id"]);
//geen product dan foutmelding
if (!$product) {
    header("Location: products.php?error=Product niet gevonden");
    exit;
}
//delete het product
$product->delete();
header("Location: products.php");
exit;
?>