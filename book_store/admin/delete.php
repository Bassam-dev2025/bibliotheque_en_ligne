<?php
include "../connexion/connexion.php";


if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];

    // Supprimer le livre dans la base
    $stmt = $conn->prepare("DELETE FROM livres WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Supprimer l'image du dossier si elle existe
        $result = $conn->query("SELECT image FROM livres WHERE id = $id");
        if ($row = $result->fetch_assoc()) {
            $image = $row['image'];
            if ($image && file_exists("../images/$image")) {
                unlink("../images/$image");
            }
        }

        header("Location: liste-livres.php");
        exit();
    } else {
        echo "Erreur lors de la suppression : " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
