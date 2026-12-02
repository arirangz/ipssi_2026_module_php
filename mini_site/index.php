<?php
$produits = [
    ["name" => "Dell Laptop", "price" => 1200],
    ["name" => "Téléphone Xiaomi", "price" => 300],
    ["name" => "Macbook", "price" => 1400],
];

?>


<?php require_once "header.php" ?>

<h1>Accueil</h1>

<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Rerum debitis voluptas nihil voluptatem repellendus dolorem commodi deleniti molestias modi ab, ad dolore mollitia, autem, aut ratione. Incidunt, quasi. Earum, voluptatum.</p>


<h2>Liste des produits</h2>
<?php
    foreach($produits as $produit) {
        require "bloc_produit.php";
    }

?>





<?php require_once "footer.php" ?>
