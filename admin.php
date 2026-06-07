<?php

session_start();

if(
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administration - Amirati</title>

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

/* HEADER */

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

nav a:hover{
    color:#8b6b4a;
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

/* ADMIN */

.admin-container{
    width:90%;
    max-width:1200px;
    margin:50px auto;
}

.admin-title{
    text-align:center;
    color:#8b6b4a;
    margin-bottom:30px;
}

.welcome-box{
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    margin-bottom:40px;
}

.welcome-box h2{
    color:#8b6b4a;
    margin-bottom:10px;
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
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.card h3{
    color:#8b6b4a;
    margin-bottom:15px;
}

.card p{
    color:#555;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    text-decoration:none;
    background:#8b6b4a;
    color:white;
    padding:12px 20px;
    border-radius:25px;
}

.btn:hover{
    background:#6d5238;
}

/* FOOTER */

footer{
    background:#f4ede3;
    text-align:center;
    padding:20px;
    margin-top:50px;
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
            <li><a href="produit.php">PRODUITS</a></li>
            <li><a href="panier.php">PANIER</a></li>
            <li><a href="contact.php">CONTACT</a></li>
        </ul>
    </nav>

    <div class="header-icons">

        <a href="logout.php" class="icon-btn">
            Déconnexion
        </a>

    </div>

</header>

<div class="admin-container">

    <h1 class="admin-title">
        Tableau de Bord Administrateur
    </h1>

    <div class="welcome-box">

        <h2>
            Bienvenue
            <?= htmlspecialchars($_SESSION['user_name']) ?>
        </h2>

        <p>
            Gérez votre boutique Amirati depuis cet espace d'administration.
        </p>

    </div>

    <div class="cards">

        <div class="card">

            <h3>📦 Produits</h3>

            <p>
                Ajouter, modifier ou supprimer les produits.
            </p>

            <a href="gestion_produits.php" class="btn">
                Gérer les produits
            </a>

        </div>

        <div class="card">

            <h3>🛒 Commandes</h3>

            <p>
                Consulter toutes les commandes des clients.
            </p>

            <a href="gestion_commandes.php" class="btn">
                Voir les commandes
            </a>

        </div>

        <div class="card">

            <h3>👥 Utilisateurs</h3>

            <p>
                Consulter les utilisateurs inscrits.
            </p>

            <a href="gestion_utilisateurs.php" class="btn">
                Voir les utilisateurs
            </a>

        </div>

        <div class="card">

            <h3>📊 Statistiques</h3>

            <p>
                Consulter les statistiques de la boutique.
            </p>

            <a href="statistiques.php" class="btn">
                Voir les statistiques
            </a>

        </div>

    </div>

</div>

<footer>

    <p>
        © 2026 Amirati - Administration
    </p>

</footer>

</body>
</html>