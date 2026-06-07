<?php
session_start();
require_once "config.php";

$stmt = $pdo->query("SELECT * FROM produits ORDER BY id ASC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits - Amirati</title>
    <link rel="stylesheet" href="css/produit.css">
</head>

<body>

<header>
    <div class="logo">
        <a href="home.php">Amirati</a>
    </div>

    <nav>
        <ul>
            <li><a href="home.php">ACCUEIL</a></li>
            <li><a href="about.php">À PROPOS</a></li>
            <li><a href="produit.php">PRODUITS</a></li>
            <li><a href="contact.php">CONTACT</a></li>
        </ul>
    </nav>

    <div class="header-icons">

        <a href="panier.php" class="icon-btn">
            🛒 Panier
        </a>

        <?php if(isset($_SESSION["user_id"])) { ?>

            <a href="dashboard.php" class="icon-btn">
                👤 <?= htmlspecialchars($_SESSION["user_name"]) ?>
            </a>

        <?php } else { ?>

            <a href="login.php" class="icon-btn">
                👤 Connexion
            </a>

        <?php } ?>

    </div>
</header>

<section class="title">
    <h1>Notre Collection</h1>
</section>

<section class="products-container">

    <?php foreach($produits as $p) { ?>

        <div class="product-card">

            <img
                src="imge/<?= htmlspecialchars($p['image']) ?>"
                alt="<?= htmlspecialchars($p['nom']) ?>"
            >

            <div class="product-info">

                <h3>
                    <?= htmlspecialchars($p['nom']) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($p['description']) ?>
                </p>

                <p class="price">
                    <?= number_format($p['prix'],2) ?> DH
                </p>

                <a
                    href="product<?= $p['id'] ?>.php"
                    class="btn-cart"
                >
                    Voir le produit
                </a>

            </div>

        </div>

    <?php } ?>

</section>

</body>
</html>