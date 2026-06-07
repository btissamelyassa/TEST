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

$commandes = $pdo->query("
SELECT commandes.*,
users.nom
FROM commandes
LEFT JOIN users
ON commandes.utilisateur_id = users.id
ORDER BY commandes.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Commandes</title>

<style>

body{
    font-family:Arial;
    background:#faf7f2;
}

.container{
    width:90%;
    margin:auto;
}

h1{
    text-align:center;
    color:#8b6b4a;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

th{
    background:#8b6b4a;
    color:white;
}

.btn{
    display:inline-block;
    margin:20px 0;
    background:#8b6b4a;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:20px;
}

</style>

</head>
<body>

<div class="container">

<a href="admin.php" class="btn">
← Retour Administration
</a>

<h1>Liste des Commandes</h1>

<table>

<tr>
    <th>ID</th>
    <th>Client</th>
    <th>Total</th>
    <th>Date</th>
</tr>

<?php foreach($commandes as $c){ ?>

<tr>

<td><?= $c['id'] ?></td>

<td><?= htmlspecialchars($c['nom']) ?></td>

<td><?= $c['total'] ?> DH</td>

<td><?= $c['date_commande'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>