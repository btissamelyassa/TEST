<?php

session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$panier = $_SESSION['panier'] ?? [];

if(empty($panier)){
    header("Location: panier.php");
    exit();
}

$total = 0;

foreach($panier as $id => $quantite){

    $stmt = $pdo->prepare(
        "SELECT prix FROM produits WHERE id=?"
    );

    $stmt->execute([$id]);

    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if($produit){
        $total += $produit['prix'] * $quantite;
    }
}

$stmt = $pdo->prepare("
INSERT INTO commandes(utilisateur_id,total)
VALUES(?,?)
");

$stmt->execute([
    $_SESSION['user_id'],
    $total
]);

unset($_SESSION['panier']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Commande Confirmée</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#faf7f2;
}

.box{
    width:600px;
    max-width:90%;
    margin:100px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h1{
    color:#8b6b4a;
    margin-bottom:20px;
}

p{
    font-size:18px;
    margin:15px 0;
}

.btn{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    background:#8b6b4a;
    color:white;
    padding:12px 25px;
    border-radius:25px;
}

.btn:hover{
    background:#6d5238;
}

</style>

</head>
<body>

<div class="box">

    <h1>✅ Commande enregistrée</h1>

    <p>
        Merci pour votre achat.
    </p>

    <p>
        Montant total :
        <strong>
            <?= number_format($total,2) ?> DH
        </strong>
    </p>

    <a href="home.php" class="btn">
        Retour à l'accueil
    </a>

</div>

</body>
</html>