<?php
include "../connexion/connexion.php";
include "tableau_de_bord.php";

$result = $conn->query("SELECT * FROM livres");

// Exemple : tableau pour stocker la liste de lecture en session
if (!isset($_SESSION['liste_lecture'])) {
    $_SESSION['liste_lecture'] = [];
}

$result = $conn->query("SELECT * FROM livres");
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des livres</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <h2 style="text-align:center;">Les livres ajoutés</h2>

    <div class="top-buttons">

    </div>

    <div class="container_liste_admin">
        <?php while ($livre = $result->fetch_assoc()) { ?>
            <div class="card_liste_admin">
                <?php if (!empty($livre['image'])) { ?>
                    <img src="../images/<?php echo htmlspecialchars($livre['image']); ?>" alt="<?= $livre['titre']; ?>"> <br> <br>
                <?php } else { ?>
                    <img src="../images/default" alt="Pas d'image"> <br>
                <?php } ?>
                <h3> <strong>Titre : </strong> <?= $livre['titre']; ?></h3> <br>
                <p> <strong>Auteur : </strong> <?= $livre['auteur']; ?></p> <br>
                <p> <strong>Description : </strong> <?= $livre['description']; ?></p> <br>
                <p> <strong>Maison d'édition : </strong> <?= $livre['maison_edition']; ?></p> <br>
                <p> <strong>Nombre d'exemplaires : </strong> <?= $livre['nombre_exemplaire']; ?></p> <br>
                
                <div class="boutons_admin">
                    <a class="modifier_admin" href="update.php?update_id=<?= $livre['id']; ?>">Modifier</a>
                    <a class="supprimer_admin" href="delete.php?delete_id=<?= $livre['id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">Supprimer</a>
                </div>
            </div>
        <?php } ?>
    </div>

</body>

</html>