<?php

// Tableau simple
$fruits = ["Banane", "Poire", "Pomme"];

foreach ($fruits as $fruit) {
    echo "<p>" . $fruit ."</p>";
}

//echo $fruits[1];

// Tableau associatif (clé => valeur)
$utilisateur = [
    "prenom" => "John",
    "nom" => "Doe"
];

//echo $utilisateur["prenom"];

$utilisateurs = [
    ["prenom" => "John", "nom" => "Doe"],
    ["prenom" => "Jane", "nom" => "Doe"],
    ["prenom" => "Mark", "nom" => "Spencer"],
];

foreach ($utilisateurs as $utilisateur) {
    echo "<p>" . $utilisateur["prenom"] . "</p>";
}
?>

<?php foreach ($utilisateurs as $utilisateur): ?>
    <p> <?= $utilisateur["prenom"] ?></p>
<?php endforeach; ?>
