<?php

session_start();

if(empty($_SESSION['panier'])){
    header("Location: panier.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Paiement - Amirati</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    background:#faf7f2;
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
    color:#8b6b4a;
    font-weight:bold;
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

.container{
    width:90%;
    max-width:700px;
    margin:50px auto;
}

.form-box{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
    color:#8b6b4a;
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

input,
textarea,
select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    background:#8b6b4a;
    color:white;
    border:none;
    padding:15px;
    border-radius:25px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#6d5238;
}

</style>

</head>
<body>

<header>

    <div class="logo">
        <a href="home.php">Amirati</a>
    </div>

    <a href="panier.php" class="icon-btn">
        Retour au panier
    </a>

</header>

<div class="container">

<div class="form-box">

<h1>Paiement & Livraison</h1>

<form action="passer_commande.php" method="POST">

<label>Nom complet</label>
<input
type="text"
name="nom"
required>

<label>Téléphone</label>
<input
type="text"
name="telephone"
required>

<label>Ville</label>
<input
type="text"
name="ville"
required>

<label>Adresse de livraison</label>
<textarea
name="adresse"
required></textarea>

<label>Mode de paiement</label>

<select
name="mode_paiement"
required>

<option value="">
Choisir un mode de paiement
</option>

<option value="Paiement à la livraison">
Paiement à la livraison
</option>

<option value="Carte bancaire">
Carte bancaire
</option>

<option value="PayPal">
PayPal
</option>

</select>

<button type="submit">
Confirmer la commande
</button>

</form>

</div>

</div>

</body>
</html>