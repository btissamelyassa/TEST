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

$utilisateurs = $pdo->query(
    "SELECT * FROM users ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Utilisateurs</title>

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
    color:#8b6b4a;
    text-align:center;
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

<h1>Utilisateurs Inscrits</h1>

<table>

<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Email</th>
    <th>Rôle</th>
</tr>

<?php foreach($utilisateurs as $u){ ?>

<tr>

<td><?= $u['id'] ?></td>

<td><?= htmlspecialchars($u['nom']) ?></td>

<td><?= htmlspecialchars($u['email']) ?></td>

<td><?= htmlspecialchars($u['role']) ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>