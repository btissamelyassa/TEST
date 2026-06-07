

  <?php

session_start();
require_once "config.php";

$message = "";
$erreur = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    if($password != $confirm_password){

        $erreur = "Les mots de passe ne correspondent pas";

    }else{

        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        if($stmt->fetch()){

            $erreur = "Cet email existe déjà";

        }else{

            $stmt = $pdo->prepare(
                "INSERT INTO users(nom,email,password,role)
                 VALUES(?,?,?,?)"
            );

            $stmt->execute([
                $nom,
                $email,
                $password,
                "client"
            ]);

            $message = "Compte créé avec succès !";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription - Amirati</title>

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

.register-container{
    max-width:500px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.register-container h1{
    text-align:center;
    color:#8b6b4a;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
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

.btn{
    width:100%;
    padding:14px;
    background:#8b6b4a;
    color:white;
    border:none;
    border-radius:30px;
    font-size:16px;
    cursor:pointer;
}

.btn:hover{
    background:#6d5238;
}

.success{
    background:#e7ffe7;
    color:green;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    text-align:center;
}

.error{
    background:#ffe5e5;
    color:red;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    text-align:center;
}

.link{
    text-align:center;
    margin-top:20px;
}

.link a{
    color:#8b6b4a;
    font-weight:bold;
    text-decoration:none;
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

<div class="register-container">

    <h1>Créer un compte</h1>

    <?php if(!empty($message)){ ?>
        <div class="success">
            <?= $message ?>
        </div>
    <?php } ?>

    <?php if(!empty($erreur)){ ?>
        <div class="error">
            <?= $erreur ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn">
            S'inscrire
        </button>

    </form>

    <div class="link">
        Déjà un compte ?
        <a href="login.php">Se connecter</a>
    </div>

</div>

<footer>
    <p>© 2026 Amirati - Tous droits réservés</p>
</footer>

</body>
</html>