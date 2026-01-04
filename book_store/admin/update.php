<?php
include "../connexion/connexion.php";
include "tableau_de_bord.php";

// Vérifier si on a un ID passé en GET
if (!isset($_GET['update_id'])) {
    header("Location: liste_livres.php");
    exit();
}

$id = (int) $_GET['update_id'];

// Récupérer les infos actuelles du livre
$stmt = $conn->prepare("SELECT * FROM livres WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Livre introuvable.";
    exit();
}

$livre = $result->fetch_assoc();
$stmt->close();

// Si le formulaire est soumis
if (isset($_POST['modifier'])) {
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $description = $_POST['description'];
    $maison_edition = $_POST['maison_edition'];
    $nombre_exemplaire = (int) $_POST['nombre_exemplaire'];
    $image = $_POST['image'];

    // Mise à jour dans la base
    $stmt = $conn->prepare("UPDATE livres SET titre = ?, auteur = ?, description = ?, maison_edition = ?, nombre_exemplaire = ?, image = ? WHERE id = ?");
    $stmt->bind_param("ssssisi", $titre, $auteur, $description, $maison_edition, $nombre_exemplaire, $image, $id);

    if ($stmt->execute()) {
        header("Location: liste-livres.php");
        exit();
    } else {
        echo "Erreur lors de la modification : " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Livre</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body class="body_update">
    <h2 class="h2_update">Modifier le livre</h2>

    <form class="form_update" action="" method="post">
        <label class="label_update">Titre :</label><br>
        <input class="input_update" type="text" name="titre" value="<?= htmlspecialchars($livre['titre']); ?>" required><br>

        <label class="label_update">Auteur :</label><br>
        <input class="input_update" type="text" name="auteur" value="<?= htmlspecialchars($livre['auteur']); ?>" required><br>

        <label class="label_update">Description :</label><br>
        <textarea class="textarea_update" name="description" rows="4" required><?= htmlspecialchars($livre['description']); ?></textarea><br>

        <label class="label_update">Maison d'édition :</label><br>
        <input class="input_update" type="text" name="maison_edition" value="<?= htmlspecialchars($livre['maison_edition']); ?>" required><br>

        <label class="label_update">Nombre d'exemplaires :</label><br>
        <input class="input_update" type="number" name="nombre_exemplaire" value="<?= htmlspecialchars($livre['nombre_exemplaire']); ?>" min="0" required><br>

        <label class="label_update">Nom de l'image :</label><br>
        <input class="input_update" type="text" name="image" value="<?= htmlspecialchars($livre['image']); ?>"><br>

        <button class="button_update" type="submit" name="modifier">Modifier</button>
    </form>
</body>

</html>
