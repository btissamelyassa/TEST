<?php

session_start();
require_once "config.php";

$erreur = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){

        // Si tes mots de passe sont enregistrés en clair
        if($password == $user["password"]){

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["nom"];
            $_SESSION["role"] = $user["role"];

            if($user["role"] == "admin"){
                header("Location: admin.php");
            }else{
                header("Location: home.php");
            }

            exit();
        }
    }

    $erreur = "Email ou mot de passe incorrect";
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - Amirati</title>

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

.login-container{
    max-width:450px;
    margin:80px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.login-container h1{
    text-align:center;
    color:#8b6b4a;
    margin-bottom:30px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
}

.login-btn{
    width:100%;
    padding:14px;
    background:#8b6b4a;
    color:white;
    border:none;
    border-radius:30px;
    font-size:16px;
    cursor:pointer;
}

.login-btn:hover{
    background:#6d5238;
}

.register-link{
    text-align:center;
    margin-top:20px;
}

.register-link a{
    color:#8b6b4a;
    text-decoration:none;
    font-weight:bold;
}

.error{
    background:#ffe5e5;
    color:red;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}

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
            <li><a href="apropos.php">À PROPOS</a></li>
            <li><a href="produit.php">PRODUITS</a></li>
            <li><a href="contact.php">CONTACT</a></li>
        </ul>
    </nav>

    <div class="header-icons">
        <a href="panier.php" class="icon-btn">🛒 Panier</a>
        <a href="login.php" class="icon-btn">👤 Connexion</a>
    </div>

</header>

<div class="login-container">

    <h1>Connexion</h1>

    <?php if(!empty($erreur)){ ?>
        <div class="error">
            <?= $erreur ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Votre email"
                required
            >
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input
                type="password"
                name="password"
                placeholder="Votre mot de passe"
                required
            >
        </div>

        <button type="submit" class="login-btn">
            Se connecter
        </button>
        <div class="register-link">
    Pas encore de compte ?
    <a href="inscription.php">Créer un compte</a>
</div>

    </form>

</div>

<footer>
    <p>© 2026 Amirati - Tous droits réservés</p>
</footer>

</body>
</html>