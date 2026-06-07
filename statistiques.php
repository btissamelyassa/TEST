<?php

session_start();
require_once "config.php";

if(
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: login.php");
    exit();
}

$nbProduits = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();

$nbUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$nbCommandes = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();

$chiffreAffaire = $pdo->query("
SELECT COALESCE(SUM(total),0)
FROM commandes
")->fetchColumn();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Statistiques - Amirati</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#faf7f2;
    margin:0;
}

header{
    background:#f4ede3;
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:35px;
    font-weight:bold;
    color:#8b6b4a;
}

.btn{
    background:#8b6b4a;
    color:white;
    text-decoration:none;
    padding:10px 20px;
    border-radius:25px;
}

.container{
    width:90%;
    max-width:1200px;
    margin:40px auto;
}

h1{
    text-align:center;
    color:#8b6b4a;
    margin-bottom:40px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card h2{
    color:#8b6b4a;
    margin-bottom:15px;
}

.card p{
    font-size:30px;
    font-weight:bold;
}

</style>

</head>
<body>

<header>

    <div class="logo">
        Amirati Admin
    </div>

    <a href="admin.php" class="btn">
        Retour Admin
    </a>

</header>

<div class="container">

    <h1>Statistiques du Site</h1>

    <div class="cards">

        <div class="card">
            <h2>Produits</h2>
            <p><?= $nbProduits ?></p>
        </div>

        <div class="card">
            <h2>Utilisateurs</h2>
            <p><?= $nbUsers ?></p>
        </div>

        <div class="card">
            <h2>Commandes</h2>
            <p><?= $nbCommandes ?></p>
        </div>

        <div class="card">
            <h2>Chiffre d'affaires</h2>
            <p><?= number_format($chiffreAffaire,2) ?> DH</p>
        </div>

    </div>

</div>

</body>
</html>