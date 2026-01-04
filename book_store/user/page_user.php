<?php
session_start();

include "../connexion/connexion.php";
?>




<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque - Accueil</title>
    <link rel="stylesheet" href="user.css?v=1.10">
</head>

<body class="body_user">

    <h1 class="h1_user fade-inH">Bienvenue dans la bibliothèque BSB</h1> <br>

    <img class="image_bienvenue" src="../images/livres.png" alt=""> <br> <br>


    <nav class="nav_user">
        <a href="liste_livres.php">Voir les livres</a> |
        <a href="recherche.php">Rechercher un livre</a> |
        <a href="logout.php">Se déconnecter</a>
    </nav>


</body> <br><br> <br> <br> <br><br>
<?php
include "../footer.php"; ?>

</html>