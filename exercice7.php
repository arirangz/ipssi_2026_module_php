<?php

function getPriceWithVAT(float $price, float $vat):float
{
    return $price + $price*$vat/100;
}
$priceWithoutVAT = 1000;
$priceWithVAT = getPriceWithVAT(1000, 20);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Exercice 7</h1>
<h2>PC Portable Dell: <?= $priceWithoutVAT ?>€ HT soit <?= $priceWithVAT ?>€ TTC</h2>
</body>
</html>