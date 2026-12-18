<?php
    //Fonction: recuperation des donnees
    function recupererDonnee($champ) {
        if (isset($_POST[$champ]) && is_string($_POST[$champ])) {
            return $_POST[$champ];
        }
        else {
            return "";
        }
    }

    //Informations personnelles
    $nom = recupererDonnee("nom");
    $email = recupererDonnee("email");
    $telephone = recupererDonnee("telephone");

    //Evaluation du produit 1
    $qualite_p1 = recupererDonnee("qualite_p1");
    $utilisation_p1 = recupererDonnee("utilisation_p1");
    $prix_p1 = recupererDonnee("prix_p1");
    $satisfaction_p1 = recupererDonnee("satisfaction_p1");
    $recommandation_p1 = recupererDonnee("recommandation_p1");
    $raison_p1 = recupererDonnee("raison_p1");
    $commentaire_p1 = recupererDonnee("commentaire_p1");

    //Evaluation du produit 2
    $qualite_p2 = recupererDonnee("qualite_p2");
    $utilisation_p2 = recupererDonnee("utilisation_p2");
    $prix_p2 = recupererDonnee("prix_p2");
    $satisfaction_p2 = recupererDonnee("satisfaction_p2");
    $recommandation_p2 = recupererDonnee("recommandation_p2");
    $raison_p2 = recupererDonnee("raison_p2");
    $commentaire_p2 = recupererDonnee("commentaire_p2");

    //Nouveautes et promotions
    $promotion_email = recupererDonnee("promotion_email");
    $promotion_sms = recupererDonnee("promotion_sms");

    //Tableau des erreurs
    $erreurs = array();

    //Validation des informations personnelles
    //Adresse e-mail
    if ($email != "") {
        if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+[.][a-zA-Z]{2,}$/', $email)) {
            $erreurs[] = "Veuillez saisir une adresse e-mail valide.";
        }
    }

    //Numero de telephone
    if ($telephone != "") {
        if (!preg_match('/^(0|\+33 ?)[1-9]( ?[0-9][0-9]){4}$/', $telephone)) {
            $erreurs[] = "Veuillez saisir un numéro de téléphone valide.";
        }
    }

    //Les produits evalues
    $produit1_evalue = ($qualite_p1 != "" || $utilisation_p1 != "" || $prix_p1 != "" || $satisfaction_p1 != "" || $recommandation_p1 != "" || $raison_p1 != "" || $commentaire_p1 != "");
    $produit2_evalue = ($qualite_p2 != "" || $utilisation_p2 != "" || $prix_p2 != "" || $satisfaction_p2 != "" || $recommandation_p2 != "" || $raison_p2 != "" || $commentaire_p2 != "");

    //Au moins un produit doit etre evalue
    if (!$produit1_evalue && !$produit2_evalue) {
        $erreurs[] = "Veuillez évaluer au moins un produit.";
    }

    //Validation des evaluations
    // Fonction: verification d'une note
    function noteValide($note) {
        return preg_match('/^[1-5]$/', $note) == 1;
    }

    //Produit 1
    if ($produit1_evalue) {
        if (!noteValide($qualite_p1) || !noteValide($utilisation_p1) || !noteValide($prix_p1) || !noteValide($satisfaction_p1)) {
            $erreurs[] = "Zip alimentaire : veuillez compléter les quatre critères de satisfaction.";
        }

        if ($recommandation_p1 != "oui" && $recommandation_p1 != "non") {
            $erreurs[] = "Zip alimentaire : veuillez répondre à la question de recommandation.";
        }
    }

    //Produit 2
    if ($produit2_evalue) {
        if (!noteValide($qualite_p2) || !noteValide($utilisation_p2) || !noteValide($prix_p2) || !noteValide($satisfaction_p2)) {
            $erreurs[] = "Brosse à dents intelligente : veuillez compléter les quatre critères de satisfaction.";
        }

        if ($recommandation_p2 != "oui" && $recommandation_p2 != "non") {
            $erreurs[] = "Brosse à dents intelligente : veuillez répondre à la question de recommandation.";
        }
    }


    //Choix de promotion
    if ($promotion_email != "" && $email == "") {
        $erreurs[] = "Veuillez renseigner votre adresse e-mail pour recevoir nos offres par e-mail.";
    }

    if ($promotion_sms != "" && $telephone == "") {
        $erreurs[] = "Veuillez renseigner votre numéro de téléphone pour recevoir nos offres par SMS.";
    }


    //Calcul des moyennes
    function calculerMoyenne($qualite, $utilisation, $prix, $satisfaction) {
        return ((int)$qualite + (int)$utilisation + (int)$prix + (int)$satisfaction) / 4;
    }

    if (count($erreurs) == 0) {
        if ($produit1_evalue) {
            $moyenne_p1 = calculerMoyenne($qualite_p1, $utilisation_p1, $prix_p1, $satisfaction_p1);
        }

        if ($produit2_evalue) {
            $moyenne_p2 = calculerMoyenne( $qualite_p2, $utilisation_p2, $prix_p2, $satisfaction_p2);
        }
    }

    //Enregistrement des donnees
    if (count($erreurs) == 0) {
        //Construction de la chaine
        $donnees = "";
        $donnees = $donnees . "***NOUVEL AVIS***\n";
        $donnees = $donnees . "1. INFORMATIONS PERSONNELLES\n";
        $donnees = $donnees . "Nom : " . $nom . "\n";
        $donnees = $donnees . "Email : " . $email . "\n";
        $donnees = $donnees . "Téléphone : " . $telephone . "\n\n";

        //Evaluation du produit 1
        if ($produit1_evalue) {
            $donnees = $donnees . "2. PRODUIT 1 : CLIP ALIMENTAIRE - BALANCE INTEGREE\n";
            $donnees = $donnees . "Qualité : " . $qualite_p1 . "/5\n";
            $donnees = $donnees . "Facilité d'utilisation : " . $utilisation_p1 . "/5\n";
            $donnees = $donnees . "Rapport qualité-prix : " . $prix_p1 . "/5\n";
            $donnees = $donnees . "Satisfaction générale : " . $satisfaction_p1 . "/5\n";
            $donnees = $donnees . "Moyenne : " . $moyenne_p1 . "/5\n";
            $donnees = $donnees . "Recommandation : " . $recommandation_p1 . "\n";
            $donnees = $donnees . "Raison : " . $raison_p1 . "\n";
            $donnees = $donnees . "Commentaire : " . $commentaire_p1 . "\n\n";
        }

        //Evaluation du produit 2
        if ($produit2_evalue) {
            $donnees = $donnees . "3. PRODUIT 2 : BROSSE A DENTS INTELLIGENTE\n";
            $donnees = $donnees . "Qualité : " . $qualite_p2 . "/5\n";
            $donnees = $donnees . "Facilité d'utilisation : " . $utilisation_p2 . "/5\n";
            $donnees = $donnees . "Rapport qualité-prix : " . $prix_p2 . "/5\n";
            $donnees = $donnees . "Satisfaction générale : " . $satisfaction_p2 . "/5\n";
            $donnees = $donnees . "Moyenne : " . $moyenne_p2 . "/5\n";
            $donnees = $donnees . "Recommandation : " . $recommandation_p2 . "\n";
            $donnees = $donnees . "Raison : " . $raison_p2 . "\n";
            $donnees = $donnees . "Commentaire : " . $commentaire_p2 . "\n\n";
        }

        //Nouveautes et promotions
        $donnees = $donnees . "4. NOUVEAUTES ET PROMOTIONS\n";

        if ($promotion_email == "oui") {
            $donnees = $donnees . "Par e-mail : oui\n";
        } else {
            $donnees = $donnees . "Par e-mail : non\n";
        }

        if ($promotion_sms == "oui") {
            $donnees = $donnees . "Par SMS : oui\n";
        } else {
            $donnees = $donnees . "Par SMS : non\n";
        }
        $donnees = $donnees . "\n\n";

        //Ouverture du fichier
        $fichier = fopen("../txt/avis.txt", "a");
        if ($fichier == false) {
            $erreurs[] = "Impossible d'ouvrir le fichier des avis.";
        } else {
            $resultat = fwrite($fichier, $donnees);

            $fermeture = fclose($fichier);

            if ($resultat === false || $resultat != strlen($donnees) || $fermeture == false) {
                $erreurs[] = "Impossible d'enregistrer votre avis.";
            }
        }
    }
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Résultat de votre avis</title>
    <link href="../css/style.css" type="text/css" rel="stylesheet">
    <link href="../css/avis.css" type="text/css" rel="stylesheet">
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

            <a href="../pages/avis.html">Avis</a>
        </nav>
    </header>


    <!-- Affichage du resultat -->
    <section class="resultat-avis">
        <?php
            if (count($erreurs) == 0) {
        ?>
                <!-- Formulaire valide -->
                <h1>Merci pour votre avis !</h1>
                <p>Votre formulaire a été traité avec succès.</p>
                <p>Votre retour nous aide à améliorer nos produits et nos services.</p>

                <div class="recapitulatif">
                    <h2>Récapitulatif de votre évaluation</h2>
                    <?php
                        if ($produit1_evalue) {
                    ?>
                            <div class="note-produit">
                                <h3>Zip alimentaire</h3>
                                <p>Note moyenne :</p>
                                <p class="note-moyenne">
                                    <?php echo $moyenne_p1; ?> / 5
                                </p>
                            </div>

                    <?php
                        }

                        if ($produit2_evalue) {
                    ?>
                            <div class="note-produit">
                                <h3>Brosse à dents intelligente</h3>
                                <p>Note moyenne :</p>
                                <p class="note-moyenne">
                                    <?php echo $moyenne_p2; ?> / 5
                                </p>
                            </div>
                    <?php
                        }
                    ?>

                </div>

                <div class="boutons-resultat">
                    <a href="../pages/index.html">Retour à l'accueil</a>
                </div>

        <?php
            }
            else {
        ?>

                <!-- Formulaire invalide -->
                <h1 class="titre-erreur">Formulaire invalide</h1>

                <p>
                    Votre formulaire n'a pas pu être validé. Veuillez vérifier les informations suivantes :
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
                    <a href="../pages/avis.html">Remplir à nouveau</a>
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
