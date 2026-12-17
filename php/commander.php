<?php

//partie info client

$nom = $_POST["pseudo"];
$prenom = $_POST["prenom"];
$email = $_POST["mail"];
$telephone = $_POST["contact"];

//partie livraison

$adresse = $_POST["add"];
$code = $_POST["code"];
$complement = $_POST["complement"];

//info produit1

$couleur1 = $_POST["couleur1"];
$qte1 = $_POST["qte1"];

//info produit2

$couleur2 = $_POST["couleur2"];
$qte2 = $_POST["qte2"];

//calcul prix

$prix1 = 12.99;
$prix2 = 19.99;

$total1 = $prix1 * $qte1;
$total2 = $prix2 * $qte2;

$total = $total1 + $total2;
?>



<!--PARTIE HTML-->


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Récapitulatif de commande</title>
	<link rel="stylesheet" href="commanderP.css">
</head>

<body>

<fieldset>
    <legend>Récapitulatif de votre commande</legend>



    <h2>Produit 1</h2>
    <p>Couleur : <?php echo $couleur1; ?></p>
    <p>Quantité : <?php echo $qte1; ?></p>
    <p>Prix : <?php echo $total1; ?> €</p>

    <h2>Produit 2</h2>
    <p>Couleur : <?php echo $couleur2; ?></p>
    <p>Quantité : <?php echo $qte2; ?></p>
    <p>Prix : <?php echo $total2; ?> €</p>

    <h2>Total : <?php echo $total; ?> €</h2>
</fieldset>
	
	
	<hr>

	<h2>Informations de livraison</h2>

	<p>Nom : <?php echo $nom; ?></p>
	<p>Prénom : <?php echo $prenom; ?></p>
	<p>Email : <?php echo $email; ?></p>
	<p>Téléphone : <?php echo $telephone; ?></p>

	<p>Adresse : <?php echo $adresse; ?></p>
	<p>Code postal : <?php echo $code; ?></p>
	<p>Complément : <?php echo $complement; ?></p>

</body>
</html>
