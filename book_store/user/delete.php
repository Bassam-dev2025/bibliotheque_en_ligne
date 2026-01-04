<?php
session_start();
include "../connexion/connexion.php";

/* Vérification sécurité */
if (!isset($_SESSION['id_lecteur']) || !isset($_GET['supprimer_id'])) {
    header("Location: liste_de_lecture.php");
    exit();
}

$id_lecteur = (int) $_SESSION['id_lecteur'];
$id_livre   = (int) $_GET['supprimer_id'];

/* Suppression uniquement pour ce lecteur et ce livre */
$sql = "DELETE FROM liste_lecture
        WHERE id_lecteur = ? AND id_livre = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_lecteur, $id_livre);
$stmt->execute();

header("Location: liste_de_lecture.php");
exit();

