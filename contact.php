<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact - Amirati</title>
<link rel="stylesheet" href="css/contact.css">
</head>

<body>

<header>

    <div class="logo">
        <a href="home.php">Amirati</a>
    </div>

    <nav>
        <ul>
            <li><a href="home.php">ACCUEIL</a></li>
            <li><a href="apropos.php">À PROPOS</a></li>
            <li><a href="produit.php">PRODUITS</a></li>
            <li><a href="contact.php">CONTACT</a></li>
            <li><a href="mentions-legales.php">MENTIONS LÉGALES</a></li>
        </ul>
    </nav>

    <div class="header-icons">

        <a href="panier.php" class="icon-btn">
            🛒 Panier
            <?php
            if(isset($_SESSION["panier"])) {
                echo "(" . count($_SESSION["panier"]) . ")";
            }
            ?>
        </a>

        <?php if(isset($_SESSION["user_id"])) { ?>

            <a href="dashboard.php" class="icon-btn">
                👤 <?php echo $_SESSION["user_name"]; ?>
            </a>

            <a href="auth/logout.php" class="icon-btn">
                🚪 Déconnexion
            </a>

        <?php } else { ?>

            <a href="index.php" class="icon-btn">
                👤 Connexion
            </a>

        <?php } ?>

    </div>

</header>

<div class="contact-container">

    <h1>Contactez-nous</h1>

    <p>
        Vous avez une question concernant nos produits ou votre commande ?
        Remplissez le formulaire ci-dessous.
    </p>

    <?php if(isset($_GET['success'])) { ?>
    <p style="color:green;">
        Votre message a été envoyé avec succès.
    </p>
<?php } ?>

    <form class="contact-form" method="POST" action="tratement-cont.php">

        <input
            type="text"
            name="nom"
            placeholder="Votre nom"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Votre adresse e-mail"
            required
        >

        <input
            type="text"
            name="sujet"
            placeholder="Sujet"
        >

        <textarea
            name="message"
            placeholder="Votre message"
            required
        ></textarea>

        <button type="submit">
            Envoyer
        </button>

    </form>

</div>

<footer>
    <p>© 2026 Amirati - Tous droits réservés</p>
</footer>

</body>
</html>