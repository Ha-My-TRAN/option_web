<?php
    //Fonction: recuperation des donnees
    function recupererDonnee($champ) {
        if (isset($_POST[$champ]) && is_string($_POST[$champ])) {
            return $_POST[$champ];
        } else {
            return "";
        }
    }

    $nom = recupererDonnee("pseudo");
    $prenom = recupererDonnee("prenom");
    $email = recupererDonnee("mail");
    $telephone = recupererDonnee("contact");
    $adresse = recupererDonnee("add");
    $code = recupererDonnee("code");
    $complement = recupererDonnee("complement");

    //Produit 1
    $couleur1 = recupererDonnee("couleur1");
    $qte1 = recupererDonnee("qte1");

    //Produit 2
    $couleur2 = recupererDonnee("couleur2");
    $qte2 = recupererDonnee("qte2");

    //Tableau des erreurs
    $erreurs = array();

    //Validation des informations personnelles
    if (!preg_match('/\S/', $nom)) {
        $erreurs[] = "Veuillez renseigner votre nom.";
    }

    if (!preg_match('/\S/', $prenom)) {
        $erreurs[] = "Veuillez renseigner votre prénom.";
    }

    if ($email == "") {
        $erreurs[] = "Veuillez renseigner votre adresse e-mail.";
    } else {
        if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+[.][a-zA-Z]{2,}$/', $email)) {
            $erreurs[] = "Veuillez saisir une adresse e-mail valide.";
        }
    }

    if ($telephone == "") {
        $erreurs[] = "Veuillez renseigner votre numéro de téléphone.";
    } else {
        if (!preg_match('/^(0|\+33 ?)[1-9]( ?[0-9][0-9]){4}$/', $telephone)) {
            $erreurs[] = "Veuillez saisir un numéro de téléphone valide.";
        }
    }

    if (!preg_match('/\S/', $adresse)) {
        $erreurs[] = "Veuillez renseigner votre adresse de livraison.";
    }

    if (strlen($code) != 5 || !preg_match('/^[0-9]{5}$/', $code)) {
        $erreurs[] = "Le code postal doit contenir cinq chiffres.";
    }

    //Validation des quantites
    function quantiteValide($qte) {
        return strlen($qte) == 1 && preg_match('/^[0-5]$/', $qte) == 1;
    }

    if (!quantiteValide($qte1)) {
        $erreurs[] = "Produit 1 : quantité invalide.";
    }

    if (!quantiteValide($qte2)) {
        $erreurs[] = "Produit 2 : quantité invalide.";
    }

    //Identification des produits commandes
    $produit1_commande = quantiteValide($qte1) && (int)$qte1 > 0;
    $produit2_commande = quantiteValide($qte2) && (int)$qte2 > 0;

    //Au moins un produit doit etre commande
    if (!$produit1_commande && !$produit2_commande) {
        $erreurs[] = "Veuillez commander au moins un produit.";
    }

    //Validation des couleurs
    function couleurValide($couleur) {
        return $couleur === "Noir" || $couleur === "Blanc" || $couleur === "Bleu" || $couleur === "Rose";
    }

    if ($produit1_commande && !couleurValide($couleur1)) {
        $erreurs[] = "Produit 1 : veuillez sélectionner une couleur valide.";
    }

    if ($produit2_commande && !couleurValide($couleur2)) {
        $erreurs[] = "Produit 2 : veuillez sélectionner une couleur valide.";
    }

    //Prix unitaires
    $prix1 = 12.99;
    $prix2 = 19.99;

    //Calcul du prix total
    if (count($erreurs) == 0) {
        $total1 = $prix1 * (int)$qte1;
        $total2 = $prix2 * (int)$qte2;

        $total = $total1 + $total2;
    }
	
	//Enregistrement des donnees
	
if (count($erreurs) == 0) {


    $donnees = "";
    $donnees = $donnees . "***NOUVELLE COMMANDE***\n";
    $donnees = $donnees . "Nom : " . $nom . "\n";
    $donnees = $donnees . "Prenom : " . $prenom . "\n";
    $donnees = $donnees . "Email : " . $email . "\n";
    $donnees = $donnees . "Telephone : " . $telephone . "\n";
    $donnees = $donnees . "Adresse : " . $adresse . "\n";
    $donnees = $donnees . "Code postal : " . $code . "\n";
    $donnees = $donnees . "Complement : " . $complement . "\n";

    if ($produit1_commande) {
        $donnees = $donnees . "1. Produit 1 : Clip alimentaire - balance integree\n";
        $donnees = $donnees . "Couleur : " . $couleur1 . "\n";
        $donnees = $donnees . "Quantite : " . $qte1 . "\n";
        $donnees = $donnees . "Prix : " . $total1 . " euros\n";
    }

    if ($produit2_commande) {
        $donnees = $donnees . "2. Produit 2 : Brosse a dents intelligente\n";
        $donnees = $donnees . "Couleur : " . $couleur2 . "\n";
        $donnees = $donnees . "Quantite : " . $qte2 . "\n";
        $donnees = $donnees . "Prix : " . $total2 . " euros\n";
    }

    $donnees = $donnees . "Total : " . $total . " euros\n\n";

    //Ouverture du fichier
    $fichier = fopen("../txt/commander.txt", "a");

    if ($fichier == false) {
        $erreurs[] = "Impossible d'ouvrir le fichier des commandes.";
    } else {
        //Ecriture dans le fichier
        $resultat = fwrite($fichier, $donnees);

        //Fermeture du fichier
        $fermeture = fclose($fichier);

        //Verification de l'enregistrement
        if ($resultat === false || $resultat != strlen($donnees) || $fermeture == false) {
                $erreurs[] = "Impossible d'enregistrer votre commande.";
            }
    }    
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Récapitulatif de commande</title>

    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="stylesheet" type="text/css" href="../css/commander.css">
</head>

<body>
    <!-- Menu de navigation -->
    <header>
        <nav class="nav-bar">
            <a href="../pages/index.html">Home</a>

            <div class="dropdown">
                <a href="#">Produits ▾</a>

                <div class="dropdown-content">
                    <a href="../pages/produit1.html">Produit 1</a>
                    <a href="../pages/produit2.html">Produit 2</a>
                </div>
            </div>

            <a href="../pages/commander.html">Commander</a>
            <a href="../pages/avis.html">Avis</a>
        </nav>
    </header>

    <!-- Affichage du resultat -->
    <section class="resultat-commande">

        <?php
            if (count($erreurs) == 0) {
        ?>

                <!-- Formulaire valide -->
                <h1>Merci pour votre commande !</h1>
                <p>Votre formulaire a été traité avec succès.</p>

                <!-- Recapitulatif des produits -->
                <div class="recapitulatif">
                    <h2>Récapitulatif de votre commande</h2>
                    <?php
                        if ($produit1_commande) {
                    ?>
                            <div class="detail-produit">

                                <h3>Clip alimentaire - balance intégrée</h3>
                                <p>Couleur : <?php echo $couleur1; ?></p>
                                <p>Quantité : <?php echo $qte1; ?></p>
                                <p>Prix unitaire : <?php echo $prix1; ?> €</p>
                                <p>Prix total : <?php echo $total1; ?> €</p>
                            </div>

                    <?php
                        }

                        if ($produit2_commande) {
                    ?>

                            <div class="detail-produit">
                                <h3>Brosse à dents intelligente</h3>
                                <p>Couleur : <?php echo $couleur2; ?></p>
                                <p>Quantité : <?php echo $qte2; ?></p>
                                <p>Prix unitaire : <?php echo $prix2; ?> €</p>
                                <p>Prix total : <?php echo $total2; ?> €</p>
                            </div>
                    <?php
                        }
                    ?>

                    <p class="prix-total">
                        Total : <?php echo $total; ?> €
                    </p>

                </div>

                <!-- Informations de livraison -->
                <div class="livraison">

                    <h2>Informations de livraison</h2>
                    <h3>Identité et contact</h3>
                    <p>Nom : <?php echo htmlspecialchars($nom); ?></p>
                    <p>Prénom : <?php echo htmlspecialchars($prenom); ?></p>
                    <p>Email : <?php echo htmlspecialchars($email); ?></p>
                    <p>Téléphone : <?php echo htmlspecialchars($telephone); ?></p>

                    <h3>Lieu de livraison</h3>
                    <p>Adresse : <?php echo htmlspecialchars($adresse); ?></p>
                    <p>Code postal : <?php echo htmlspecialchars($code); ?></p>

                    <?php
                        if ($complement != "") {
                    ?>

                            <p>Complément : <?php echo htmlspecialchars($complement); ?></p>

                    <?php
                        }
                    ?>

                </div>

                <div class="boutons-resultat">
                    <a href="../pages/index.html">Retour à l'accueil</a>
                </div>

        <?php
            } else {
        ?>

                <!-- Formulaire invalide -->
                <h1 class="titre-erreur">Formulaire invalide</h1>

                <p>
                    Votre commande n'a pas pu être validée. Veuillez vérifier les informations suivantes :
                </p>

                <div class="liste-erreurs">
                    <ul>
                        <?php
                            foreach ($erreurs as $erreur) {
                                echo "<li>" . $erreur . "</li>";
                            }
                        ?>
                    </ul>

                </div>

                <div class="boutons-resultat">
                    <a href="../pages/commander.html">Remplir à nouveau</a>
                    <a href="../pages/index.html">Retour à l'accueil</a>

                </div>

        <?php
            }
        ?>
    </section>

    <!-- Pied de page -->
    <footer>
        <h2>Contacts</h2>
        <p>E-mail : optionweb@gmail.com</p>
        <p>Téléphone : +33xxxxxxxxx</p>
    </footer>

</body>
</html>
