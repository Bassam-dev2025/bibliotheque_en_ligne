<?php
include "securite.php";
include "../connexion/connexion.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="body_bord">

    <header class="dashboard-header">
    <div class="header-left">
        <img src="../images/arriere.png" alt="Logo Bibliothèque" class="logo">
        <span class="app-name">Bibliothèque en ligne</span>
    </div>

    <div class="header-right">
        <img src="../images/ma-photo.jpeg" alt="Admin" class="photo">
        <span class="welcome-text">Bienvenue, Administrateur</span>
    </div>
</header>
        <h1>Tableau de bord administrateur</h1>
    <nav>
        <ul>
            <li>
                <a href="ajout_livres.php"><i class="fas fa-book-medical"></i> Ajouter un livre</a>
            </li>
            <li>
                <a href="liste-livres.php"><i class="fas fa-book"></i> Liste des livres</a>
            </li>
            <li>
                <a href="lecteurs.php"><i class="fas fa-users"></i> Liste des lecteurs</a>
            </li>
            <li>
                <a href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </li>
        </ul>
    </nav>



</body>

</html>