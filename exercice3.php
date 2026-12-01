<?php
    $userName = "Yoshi56";
    $score = 50;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if ($score < 100) {
            echo "Il faut au moins 100 points pour accéder au niveau bonus.";
        } else {
            echo "Bienvenue dans le niveau bonus, $userName !";
        }
    ?>


    <?php if ($score < 100): ?>
        <h2>Score : <?= $score ?> </h2>
        <p>Il faut au moins 100 points pour accéder au niveau bonus.</p>
    <?php else: ?>
        <h2>Bienvenue dans le niveau bonus <?= $userName ?></h2>
    <?php endif;?>

    
</body>
</html>