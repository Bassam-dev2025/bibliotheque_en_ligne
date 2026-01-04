<?php
include "../connexion/connexion.php";
include "tableau_de_bord.php";

$message = "";

if (isset($_POST['ajouter'])) {

    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $description = trim($_POST['description']);
    $maison_edition = trim($_POST['maison_edition']);
    $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
    $image = trim($_POST['image']);

    if (empty($titre) || empty($auteur) || empty($maison_edition) || empty($description) || empty($nombre_exemplaire)) {
        $message = "Les champs Titre, Auteur, Maison d'édition, Description et Nombre d'exemplaires sont obligatoires.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire, image)
             VALUES (?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssis", $titre, $auteur, $description, $maison_edition, $nombre_exemplaire, $image);

        if ($stmt->execute()) {
            header("location: liste-livres.php");
        } else {
            $message = "Erreur lors de l'ajout du livre."; exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <div class="card_ajout">
        <h2 class="h2_ajout">Ajouter un livre</h2>

        <?php if (!empty($message)): ?>
            <div class="message_ajout"><?= $message ?></div>
        <?php endif; ?>

        <form class="form-ajout" method="post">
            <div class="form-group">
                <label class="label_ajout">Titre du livre</label> 
                <input class="input_ajout" type="text" name="titre" required>
            </div> <br>

            <div class="form-group">
                <label class="label_ajout">Auteur</label>
                <input class="input_ajout" type="text" name="auteur" required>
            </div> <br>

            <div class="form-group">
                <label class="label_ajout">Description</label>
                <textarea class="textarea_ajout" name="description"></textarea>
            </div> <br>

            <div class="form-group">
                <label class="label_ajout">Maison d’édition</label>
                <input class="input_ajout" type="text" name="maison_edition">
            </div> <br>

            <div class="form-group">
                <label class="label_ajout">Nombre d’exemplaires</label>
                <input class="input_ajout" type="number" name="nombre_exemplaire" min="1" required>
            </div> <br>

            <div class="form-group">
                <label class="label_ajout">Image</label>
                <input class="input_ajout" type="text" name="image" required>
            </div> <br>

            <button class="button_ajout" type="submit" name="ajouter">Ajouter le livre</button>
        </form>
    </div>

</body>

</html>