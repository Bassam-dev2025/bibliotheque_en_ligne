<?php
session_start();
include "../connexion/connexion.php";

/* Vérification utilisateur connecté */
if (!isset($_SESSION['id_lecteur'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_lecteur'];

/* Suppression d'un livre */
if (isset($_GET['supprimer_id'])) {
    $id_livre = (int) $_GET['supprimer_id'];

    $stmt = $conn->prepare(
        "DELETE FROM liste_lecture 
         WHERE id_livre = ? AND id_lecteur = ?"
    );
    $stmt->bind_param("ii", $id_livre, $id_user);
    $stmt->execute();

    header("Location: liste_lecture.php");
    exit();
}

/* Récupération des livres de la liste de lecture */
$sql = "
    SELECT 
        livres.*,
        liste_lecture.date_emprunt,
        liste_lecture.date_retour
    FROM liste_lecture
    JOIN livres ON livres.id = liste_lecture.id_livre
    WHERE liste_lecture.id_lecteur = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

/* Vérification liste vide */
if ($result->num_rows === 0) {
    echo "<p style='text-align:center;'>Votre liste de lecture est vide.</p>";
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma liste de lecture</title>
    <link rel="stylesheet" href="user.css?v=1.10">
</head>

<body class="body_ma_liste">

    <h2 style="text-align:center;">Ma liste de lecture</h2>

    <div class="container">
        <?php while ($livre = $result->fetch_assoc()) { ?>
            <div class="card_ma_liste fade-in">
                <img src="../images/<?= $livre['image'] ?: 'arriere.png'; ?>" alt="" style="
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 10px;
        display: block;
        margin-bottom: 10px;
    ">
                <br>
                <h3><?= htmlspecialchars($livre['titre']); ?></h3> <br>
                <p><?= htmlspecialchars($livre['auteur']); ?></p> <br>
                <p><strong>Date d'emprunt: </strong> <?= $livre['date_emprunt']; ?></p> <br>
                <p><strong>Date de retour: </strong> <?= $livre['date_retour']; ?></p> <br>

                <div class="buton_delete"><a href="delete.php?supprimer_id=<?= $livre['id']; ?>" class="btn-supprimer"
                        onclick="return confirm('Voulez-vous supprimer ce livre de la liste ?');">
                        Supprimer
                    </a></div>

            </div>

        <?php } ?>
    </div>

</body>

<?php
include "../footer.php"; ?>

</html>