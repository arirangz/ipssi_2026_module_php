<?php
 
$films = [
    ["title" => "Inception", "year" => 2010, "director" => "Christopher Nolan"],
    ["title" => "Tenet", "year" => 2022, "director" => "Christopher Nolan"],
    ["title" => "L'Odysée d'Ulysse", "year" => 2026, "director" => "Christopher Nolan"],

];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>

        <?php foreach($films as $film): ?>
            <li><?= $film["title"] ?>, année : <?= $film["year"] ?></li>
        <?php endforeach; ?>
    </ul>
    
</body>
</html>