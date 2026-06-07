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

/* AJOUT PRODUIT */

if(isset($_POST['ajouter'])){

    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $image = $_POST['image'];

    $stmt = $pdo->prepare(
        "INSERT INTO produits(nom,description,prix,image)
         VALUES(?,?,?,?)"
    );

    $stmt->execute([
        $nom,
        $description,
        $prix,
        $image
    ]);
}

/* SUPPRESSION */

if(isset($_GET['supprimer'])){

    $id = $_GET['supprimer'];

    $stmt = $pdo->prepare(
        "DELETE FROM produits WHERE id=?"
    );

    $stmt->execute([$id]);
}

$produits = $pdo->query(
    "SELECT * FROM produits ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Produits</title>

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

.container{
    width:90%;
    max-width:1200px;
    margin:40px auto;
}

h1{
    text-align:center;
    color:#8b6b4a;
    margin-bottom:30px;
}

.form-box{
    background:white;
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

input,
textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    background:#8b6b4a;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:25px;
    cursor:pointer;
}

button:hover{
    background:#6d5238;
}

table{
    width:100%;
    background:white;
    border-collapse:collapse;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

th,td{
    padding:15px;
    border:1px solid #ddd;
    text-align:center;
}

img{
    width:80px;
    height:80px;
    object-fit:cover;
}

.delete-btn{
    background:red;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:8px;
}

.delete-btn:hover{
    background:darkred;
}

</style>
</head>
<body>

<header>

    <div class="logo">
        <a href="admin.php">Amirati Admin</a>
    </div>

    <a href="admin.php" class="icon-btn">
        Retour Dashboard
    </a>

</header>

<div class="container">

    <h1>Gestion des Produits</h1>

    <div class="form-box">

        <form method="POST">

            <input
                type="text"
                name="nom"
                placeholder="Nom du produit"
                required
            >

            <textarea
                name="description"
                placeholder="Description"
                required
            ></textarea>

            <input
                type="number"
                step="0.01"
                name="prix"
                placeholder="Prix"
                required
            >

            <input
                type="text"
                name="image"
                placeholder="Nom de l'image (ex: hijab.jpg)"
                required
            >

            <button
                type="submit"
                name="ajouter"
            >
                Ajouter Produit
            </button>

        </form>

    </div>

    <table>

        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Action</th>
        </tr>

        <?php foreach($produits as $p){ ?>

        <tr>

            <td>
                <?= $p['id'] ?>
            </td>

            <td>
                <img
                    src="imge/<?= htmlspecialchars($p['image']) ?>"
                    alt=""
                >
            </td>

            <td>
                <?= htmlspecialchars($p['nom']) ?>
            </td>

            <td>
                <?= $p['prix'] ?> DH
            </td>

            <td>
                

                <a
                    href="?supprimer=<?= $p['id'] ?>"
                    class="delete-btn"
                    onclick="return confirm('Supprimer ce produit ?')"
                >
                    Supprimer
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>