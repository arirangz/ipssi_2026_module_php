
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Exemple POST</h1>
    <form action="" method="post">
        <p>
            <label for="prenom">Entrez votre prénom</label>
            <input type="text" name="prenom" id="prenom">
        </p>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["prenom"])): ?>
    <section>
        <h2>Affichage des données</h2>
        <p>Prénom :  <?= htmlspecialchars($_POST["prenom"]) ?></p>
    </section>
    <?php endif; ?>
</body>

</html>