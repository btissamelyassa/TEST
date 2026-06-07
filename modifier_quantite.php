<?php

session_start();

$id = $_GET['id'];
$action = $_GET['action'];

if(isset($_SESSION['panier'][$id])){

    if($action == "plus"){
        $_SESSION['panier'][$id]++;
    }

    if($action == "moins"){

        $_SESSION['panier'][$id]--;

        if($_SESSION['panier'][$id] <= 0){
            unset($_SESSION['panier'][$id]);
        }
    }
}

header("Location: panier.php");
exit();