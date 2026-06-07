<?php

session_start();
require_once "config.php";

$panier = $_SESSION['panier'] ?? [];

$totalGeneral = 0;

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon Panier</title>

<style>

table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ddd;
    padding:15px;
    text-align:center;
}

img{
    width:80px;
    height:80px;
    object-fit:cover;
}

.btn{
    padding:5px 10px;
    text-decoration:none;
    background:#8b6b4a;
    color:white;
    border-radius:5px;
}

.total{
    width:90%;
    margin:30px auto;
    text-align:right;
    font-size:22px;
    font-weight:bold;
}
header{
    background:#f4ede3;
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo a{
    text-decoration:none;
    font-size:38px;
    font-weight:bold;
    color:#8b6b4a;
}

nav ul{
    display:flex;
    list-style:none;
    gap:30px;
}

nav a{
    text-decoration:none;
    color:#333;
    font-weight:bold;
}

.header-icons{
    display:flex;
    gap:15px;
}

.icon-btn{
    text-decoration:none;
    background:#8b6b4a;
    color:white;
    padding:10px 18px;
    border-radius:25px;
}

.icon-btn:hover{
    background:#6d5238;
}

</style>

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
        </a>

        <?php if(isset($_SESSION['user_id'])) { ?>

            <a href="logout.php" class="icon-btn">
                Déconnexion
            </a>

        <?php } else { ?>

            <a href="login.html" class="icon-btn">
                👤 Connexion
            </a>

        <?php } ?>

    </div>

</header>
<div style="text-align:center;margin-top:30px;">

    <a href="produit.php" class="btn">
        ← Continuer les achats
    </a>

</div>

<h1 style="text-align:center">Mon Panier</h1>

<?php if(empty($panier)){ ?>

<h2 style="text-align:center">
Votre panier est vide
</h2>

<?php } else { ?>

<table>

<tr>
    <th>Photo</th>
    <th>Produit</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Sous-total</th>
    <th>Action</th>
</tr>

<?php

foreach($panier as $id => $quantite){

    $stmt = $pdo->prepare(
        "SELECT * FROM produits WHERE id=?"
    );

    $stmt->execute([$id]);

    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if($produit){

        $sousTotal =
            $produit['prix'] * $quantite;

        $totalGeneral += $sousTotal;

?>

<tr>

<td>
<img src="imge/<?= $produit['image'] ?>">
</td>

<td>
<?= htmlspecialchars($produit['nom']) ?>
</td>

<td>
<?= $produit['prix'] ?> DH
</td>

<td>

<a class="btn"
href="modifier_quantite.php?id=<?= $id ?>&action=moins">
-
</a>

<?= $quantite ?>

<a class="btn"
href="modifier_quantite.php?id=<?= $id ?>&action=plus">
+
</a>

</td>

<td>
<?= number_format($sousTotal,2) ?> DH
</td>

<td>

<a class="btn"
href="supprimer_produit.php?id=<?= $id ?>">
Supprimer
</a>

</td>

</tr>

<?php
    }
}
?>

</table>

<div class="total">

Total :
<?= number_format($totalGeneral,2) ?> DH

</div>

<?php } ?>

</table>



<div style="text-align:center;margin:30px;">

    <a href="passer_commande.php"
       class="btn"
       style="padding:15px 30px;font-size:18px;">
        Valider la commande
    </a>

</div>

<?php  ?>



</body>
</html>