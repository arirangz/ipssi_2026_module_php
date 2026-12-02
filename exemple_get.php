<?php
/*
    http://localhost/cours_php/exemple_get.php?nom=Doe&prenom=John

    XSS = Cross-site scripting
*/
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
        if (isset($_GET["prenom"])) {
            echo htmlspecialchars($_GET["prenom"]);
        } else {
            echo "il manque le prénom";
        }
    ?>
    
    
</body>
</html>