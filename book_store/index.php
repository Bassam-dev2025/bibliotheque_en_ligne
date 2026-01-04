<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "connexion/connexion.php";

if (isset($_POST['connecter'])) {

    $email = trim($_POST['email']);
    $mdp = trim($_POST['password']);

    if (empty($email) || empty($mdp)) {
        $error = "Veuillez remplir tous les champs";
    } else {

        $sql = "SELECT * FROM lecteurs WHERE email = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("Erreur SQL : " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {

            if (password_verify($mdp, $user['mot_de_passe'])) {

                session_regenerate_id(true); // très important pour la sécurité

                $_SESSION['id_lecteur'] = $user['id'];
                $_SESSION['role'] = $user['role'];

                unset($_SESSION['liste_lecture']); // évite les restes de session


                $_SESSION['liste_lecture'] = [];

                if ($user['role'] === 'admin') {
                    header("Location: admin/tableau_de_bord.php");
                    exit();
                } else {
                    header("Location: user/page_user.php");
                    exit();
                }

            } else {
                $error = "Email ou mot de passe incorrect";
            }

        } else {
            $error = "Email ou mot de passe incorrect";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bibliothèque en ligne | Connexion</title>
    <link rel="stylesheet" href="P_acceuil.css" />
</head>


<body>

    <div class="container">
        <div class="left">
            <h1>Bibliothèque BSB en ligne</h1>
            <p>Accédez à des centaines de livres numériques, gérez vos emprunts et découvrez de nouvelles lectures en
                toute simplicité.</p>
        </div>

        <div class="right">
            <h2>Connexion</h2>

            <?php if (!empty($error)): ?>
                <div id="error-message" style="color:red; margin-bottom:10px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="exemple@email.com">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="********">
                </div>

                <button type="submit" name="connecter">Se connecter</button>

            </form>

            <div class="links">
                <p><a href="user/inscription.php">Créer un compte</a> | <a href="user/recuperation_mdp.php">Mot de passe
                        oublié ?</a></p>
            </div>
        </div>
    </div>

    <script src="conn.js?v=1.0"></script>

</body>

</html>