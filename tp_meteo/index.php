<?php
$villes = [
    ["name" => "Montpellier", "weather" => "ensoleillé", "min_temp" => 2, "max_temp"=>10],
    ["name" => "Nice", "weather" => "ensoleillé", "min_temp" => 1, "max_temp"=>10],
    ["name" => "Lille", "weather" => "nuageux", "min_temp" => 0, "max_temp"=>5],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP Météo</title>
</head>
<body>
    <h1>TP Météo</h1>
    <form action="" method="post">
        <select name="ville" id="ville">
            <?php foreach($villes as $index=>$ville): ?>
                <option value="<?= $index ?>"><?= $ville["name"] ?></option>
            <?php endforeach ?>
        </select>
        <input type="submit" value="Voir la météo">
    </form>
    <section>
        
    </section>
</body>
</html>