<?php
session_start();
include "../connexion/connexion.php";


$result = null;

if (isset($_POST['rechercher'])) {
    $mot = "%" . $_POST['mot'] . "%";

    $sql = "SELECT * FROM livres WHERE titre LIKE ? OR auteur LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $mot, $mot);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche de livres</title>
    <link rel="stylesheet" href="user.css?v=1.10">
</head>

<body class="body_recherche">

    <h1 style="text-align:center;">Recherche de livres</h1>

    <form class="form_recherche" method="post" style="text-align:center; margin-bottom:20px;">
        <input class="input_recherche" type="text" name="mot" placeholder="Titre ou auteur" required>
        <button type="submit" name="rechercher" class="button_recherche">Rechercher</button> <br>
    </form>

    <?php if ($result && $result->num_rows > 0) { ?>
        <div class="card_recherche">
            <?php while ($livre = $result->fetch_assoc()) { ?>
                <div class="card_recherche_image">
                    <?php if (!empty($livre['image'])) { ?>
                        <img src="../images/<?= $livre['image']; ?>" alt="<?= $livre['titre']; ?>"> <br>
                    <?php } else { ?>
                        <img src="../images/arriere.png" alt="Pas d'image">
                    <?php } ?>
                    <h3><?= $livre['titre']; ?></h3> <br>
                    <p><?= $livre['auteur']; ?></p> <br>
                    <a href="detail_livre.php?id=<?= $livre['id']; ?>">Voir détails</a>
                </div>
            <?php } ?>
        </div>
    <?php } elseif (isset($_POST['rechercher'])) { ?>
        <p style="text-align:center;">Aucun livre trouvé pour « <?= htmlspecialchars($_POST['mot']); ?> »</p>
    <?php } ?>


</body> <br><br><br>

<?php
include "../footer.php"; ?>

</html>