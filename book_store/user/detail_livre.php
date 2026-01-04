<?php
session_start();
include "../connexion/connexion.php";


if (!isset($_GET['id'])) {
    die("Livre introuvable");
}

$id = $_GET['id'];

$sql = "SELECT * FROM livres WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$livre = $result->fetch_assoc();

if (!$livre) {
    die("Livre non trouvé");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Détails du livre</title>
<link rel="stylesheet" href="user.css?v=1.10">
</head>
<body class="body_detail">

<div class="detail-card fade-in">
    <?php if (!empty($livre['image'])) { ?>
        <img src="../images/<?= $livre['image']; ?>" alt="<?= $livre['titre']; ?>">
    <?php } else { ?>
        <img src="../images/.png" alt="Pas d'image">
    <?php } ?>

    <h2><?= $livre['titre']; ?></h2>
    <p><strong>Auteur :</strong> <?= $livre['auteur']; ?></p>
    <p><strong>Description :</strong> <?= $livre['description']; ?></p>
    <p><strong>Maison d'édition :</strong> <?= $livre['maison_edition']; ?></p>
    <p><strong>Nombre d'exemplaire :</strong> <?= $livre['nombre_exemplaire']; ?></p>

    <div class="retour"><a href="liste_livres.php">Retour à la liste</a></div>

</div>

</body>

<?php
include "../footer.php"; ?>

</html>

