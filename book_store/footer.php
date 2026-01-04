<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

</body>

</html>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">
        <!-- Section Présentation -->
        <div class="footer-section">
            <h3>Bibliothèque BSB</h3>
            <p>Découvrez nos livres, conseils et nouveautés. Votre espace de lecture et de savoir.</p>
        </div>

        <!-- Section Liens -->
        <div class="footer-section">
            <h3>Liens utiles</h3>
            <ul>
                <li><a href="page_user.php">Accueil</a></li> <br>
                <li><a href="liste_livres.php">Nos livres</a></li> <br>
                <li><a href="logout.php">Déconnexion</a></li> <br>
            </ul>
        </div>

        <!-- Section Contact + Réseaux -->
        <div class="footer-section">
            <h3>Contact</h3>

            <p class="contact">
                <i class="fas fa-envelope"></i>
                Email: alhikmahservice19@gmail.com
            </p>
            <br> <br>
            <p class="contact">
                <i class="fas fa-phone"></i>
                +228 92510586 |
                +228 98364716
            </p>
            <br> <br>
            <p>Adresse: Lomé, Togo</p> <br><br>

            <div class="social-icons">
                <a href="https://www.facebook.com/share/1BptHPF8zi/" target="_blank"><i
                        class="fab fa-facebook-f"></i></a>
                <a href="https://wa.me/22892510586" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="https://www.linkedin.com/in/bassamou-bassam-b46807392?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app"
                    target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <!-- Bas du footer -->
    <div class="footer-bottom">
        &copy; 2026 Bibliothèque BSB. Tous droits réservés.
    </div>

    <!-- CSS intégré -->
    <style>
        /* Footer Général */
        .footer {
            background-color: #022b49ff;
            color: #ffffff;
            padding: 40px 20px 20px 20px;
            font-family: 'Arial', sans-serif;
            text-align: center;
            width: 100%;
            /* Change width fixe à 100% pour responsive */
            box-sizing: border-box;
            /* pour inclure le padding dans la largeur */
        }

        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            max-width: 1200px;
            margin: auto;
        }

        .footer-section {
            flex: 1 1 250px;
            margin: 10px;
        }

        .footer-section h3 {
            color: #06b9ffff;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .footer-section p,
        .footer-section li {
            font-size: 14px;
            line-height: 1.6;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: #04cafcff;
        }

        /* Réseaux sociaux */

        .contact p a {
            color: white;
            text-decoration: none;
        }

        .social-icons {
            margin-top: 10px;
        }

        .social-icons a {
            display: inline-block;
            margin-right: 10px;
            transition: transform 0.3s;
            color: white;
        }

        .social-icons a:hover {
            transform: scale(1.2);
        }


        /* Bas du footer */
        .footer-bottom {
            text-align: center;
            margin-top: 20px;
            border-top: 1px solid #ffffff50;
            padding-top: 15px;
            font-size: 13px;
            color: #ffffffaa;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .footer-container {
                flex-direction: column;
                text-align: center;
            }

            .footer-section {
                margin: 15px 0;
            }

             .footer {
                padding: 20px 10px;
                /* padding réduit sur mobile */
                font-size: 14px;
                /* texte plus petit pour mobile */
            }
        }

    </style>
</footer>