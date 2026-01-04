<?php
include "../connexion/connexion.php";
include "tableau_de_bord.php";

$sql = "SELECT id, nom, prenom, email, mot_de_passe, role FROM lecteurs";
$result = $conn->query($sql);

if (!$result) {
    die("Erreur SQL : " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des lecteurs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: white;
            margin-bottom: 20px;
        }

        table {
            width: 90%;
            margin: 0 auto 30px auto;
            border-collapse: collapse;
            background-color: white; /* couleur originale */
            color: black;           /* couleur originale */
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #007BFF; /* couleur originale */
            color: #fff;               /* couleur originale */
        }

      /* Responsive : transformer en cartes sur mobile */
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
        width: 100%;
    }

    thead tr {
        display: none; /* Masquer l’entête classique */
    }

    tr {
        margin-bottom: 20px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        padding: 15px;
        word-wrap: break-word; /* couper les mots trop longs */
        overflow-wrap: break-word; /* compatibilité */
    }

    td {
        border: none;
        position: relative;
        padding-left: 50%;
        text-align: left;
        font-size: 14px;
        color: black;
        word-wrap: break-word; /* couper les mots trop longs */
        overflow-wrap: break-word;
    }

    td::before {
        position: absolute;
        top: 12px;
        left: 15px;
        width: 45%;
        white-space: nowrap;
        font-weight: bold;
        color: black;
    }

    td:nth-of-type(1)::before { content: "ID"; }
    td:nth-of-type(2)::before { content: "Nom"; }
    td:nth-of-type(3)::before { content: "Prénom"; }
    td:nth-of-type(4)::before { content: "Email"; }
    td:nth-of-type(5)::before { content: "Mot de passe"; }
    td:nth-of-type(6)::before { content: "Rôle"; }
}
    </style>
</head>
<body>

<h2>Liste des lecteurs</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Mot de passe</th>
            <th>Rôle</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($lecteur = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $lecteur['id']; ?></td>
            <td><?= htmlspecialchars($lecteur['nom']); ?></td>
            <td><?= htmlspecialchars($lecteur['prenom']); ?></td>
            <td><?= htmlspecialchars($lecteur['email']); ?></td>
            <td><?= $lecteur['mot_de_passe']; ?></td>
            <td><?= $lecteur['role']; ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

</body>
</html>
