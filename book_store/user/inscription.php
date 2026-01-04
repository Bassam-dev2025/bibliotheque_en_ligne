<?php
session_start();
include "../connexion/connexion.php";

$message = "";

if (isset($_POST['inscrire'])) {
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $mot_de_passe_conf = $_POST['mot_de_passe_conf'];

    if (empty($prenom) || empty($nom) || empty($email) || empty($mot_de_passe) || empty($mot_de_passe_conf)) {
        $message = "Tous les champs sont obligatoires.";
    } elseif ($mot_de_passe !== $mot_de_passe_conf) {
        $message = "Les mots de passe ne correspondent pas.";
    } else {
        $check = $conn->prepare("SELECT id FROM lecteurs WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $role = "user";

            $stmt = $conn->prepare(
                "INSERT INTO lecteurs (prenom, nom, email, mot_de_passe, role)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssss", $prenom, $nom, $email, $hash, $role);

            if ($stmt->execute()) {
                $message = "Inscription réussie. Vous pouvez vous connecter.";
            } else {
                $message = "Erreur lors de l'inscription.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Bibliothèque</title>
    <link rel="stylesheet" href="user.css?v=1.10">
</head>

<body class="body_insc">

    <div class="card_insc">
        <h2>Inscription</h2>

        <?php if (!empty($message)): ?>
            <div class="message" id="error_message"><?= $message ?></div>
        <?php endif; ?>

        <form class="form_insc" method="post">
            <div class="form-insc">
                <label class="label_insc" for="prenom">Prénom</label>
                <input class="input_insc" type="text" name="prenom" id="prenom" required>
            </div>

            <div class="form-insc">
                <label class="label_insc" for="nom">Nom</label>
                <input class="input_insc" type="text" name="nom" id="nom" required>
            </div>

            <div class="form-insc">
                <label class="label_insc" for="email">Adresse email</label>
                <input class="input_insc" type="email" name="email" id="email" required>
            </div>

            <div class="form-insc">
                <label class="label_insc" for="mot_de_passe">Mot de passe</label>
                <input class="input_insc" type="password" name="mot_de_passe" id="mot_de_passe" required>
            </div>

            <div class="form-insc">
                <label class="label_insc" for="mot_de_passe_conf">Confirmer le mot de passe</label>
                <input class="input_insc" type="password" name="mot_de_passe_conf" id="mot_de_passe_conf" required>
            </div>

            <button class="button_insc" type="submit" name="inscrire">S'inscrire</button>
        </form>
    </div>

    <script src="../conn.js?v=1.0"></script>

</body>

</html>