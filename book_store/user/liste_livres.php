<?php
session_start();
include "../connexion/connexion.php";

/* Simulation si pas encore de système login
   À SUPPRIMER quand vous aurez l'authentification */
if (!isset($_SESSION['id_lecteur'])) {
    $_SESSION['id_lecteur'] = 1; // utilisateur test
}

$id_user = $_SESSION['id_lecteur'];

/* Ajouter un livre à la liste de lecture */

if (isset($_GET['ajouter_id'])) {

    $id_livre = intval($_GET['ajouter_id']);
    $id_user = $_SESSION['id_lecteur']; // utilisateur connecté

    $date_emprunt = date('Y-m-d');
    $date_retour = date('Y-m-d', strtotime('+7 days')); // durée emprunt

    /* Requête sécurisée : empêche le doublon */
    $sql = "INSERT INTO liste_lecture (id_lecteur, id_livre, date_emprunt, date_retour)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                date_emprunt = VALUES(date_emprunt),
                date_retour  = VALUES(date_retour)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $id_user, $id_livre, $date_emprunt, $date_retour);
    $stmt->execute();

    /* Optionnel : message si le livre était déjà présent */
    if ($stmt->affected_rows == 0) {
        $_SESSION['message'] = "Ce livre est déjà dans votre liste de lecture.";
    }

    header("Location: liste_livres.php");
    exit();
}


/* Récupérer les livres */
$result = $conn->query("SELECT * FROM livres");

/* Compter les livres dans la liste de lecture */
$sqlCount = "SELECT COUNT(*) AS total
             FROM liste_lecture
             WHERE id_lecteur = ?";
$stmtCount = $conn->prepare($sqlCount);
$stmtCount->bind_param("i", $id_user);
$stmtCount->execute();
$countResult = $stmtCount->get_result()->fetch_assoc();
$nb_livres = $countResult['total'];
?>




<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des livres</title>
    <link rel="stylesheet" href="user.css?v=1.1.0">
</head>

<body class="body_liste">

    <h1 class="h1_liste" style="text-align:center;">Nos livres disponibles</h1> <br> <br>

    <div class="top-buttons">
        <a href="recherche.php">Rechercher un livre</a>
        <a href="liste_de_lecture.php">
            Ma liste de lecture (<?= $nb_livres; ?>)
        </a>
    </div>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<p style='color:white;'>" . $_SESSION['message'] . "</p>";
        unset($_SESSION['message']);
    } ?>

    <div class="container">
        <?php while ($livre = $result->fetch_assoc()) { ?>
            <div class="card fade-in">
                <?php if (!empty($livre['image'])) { ?>
                    <img src="../images/<?= $livre['image']; ?>" alt="<?= $livre['titre']; ?>"> <br> <br>
                <?php } else { ?>
                    <img src="../images/arriere.png" alt="Pas d'image">
                <?php } ?>
                <h3><?= $livre['titre']; ?></h3> <br>
                <p><?= $livre['auteur']; ?></p>

                <div class="bouton_lis_liv">
                    <a href="detail_livre.php?id=<?= $livre['id']; ?>">Voir détails</a>

                    <form class="form_liste_livres" method="get" style="margin-top:5px;">
                        <input type="hidden" name="ajouter_id" value="<?= $livre['id']; ?>">
                        <button type="submit">Ajouter à ma liste</button>
                    </form>
                </div>

            </div>
        <?php } ?>
    </div>

</body>

<?php
include "../footer.php"; ?>

</html>