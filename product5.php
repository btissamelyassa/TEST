<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/product5.css">
</head>
<script>
function changeImage(newImage){
    document.getElementById("mainImage").src = newImage;
}
</script>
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
            <li><a href="mentions-legales.php">MENTIONS LÉGALES</a></li>
        </ul>
    </nav>

    <div class="header-icons">

        <a href="panier.html" class="icon-btn">
            🛒 Panier
        </a>

        <a href="login.html" class="icon-btn">
            👤 Connexion
        </a>

    </div>

</header>
    <div class="product-container">

    <div class="gallery">

        <img id="mainImage" src="imge/Printed Modal.webp" alt="Hijab">

        <div class="thumbnails">
            <img src="imge/Printed Modal.webp"
                 onclick="changeImage(this.src)">

        </div>

    </div>
     <div class="product-info">

        <h1>printed Modal </h1>

        <p class="price">250 DH</p>

        <h3>Couleurs disponibles</h3>

        <div class="colors">

           

            <span class="color pink"
                  onclick="changeImage('imge/Printed Modal.webp')">
            </span>

           

        </div>

        <div class="product-info">

       

        <div class="stars">
            ★★★★★
            <span>(269 Avis)</span>
        </div>

        

        <p class="description">
            Hijab élégant avec motifs floraux doux.
            Tissu léger, confortable et parfait
            pour un style moderne et raffiné.
        </p>

        <p class="stock">● Produit disponible</p>

        <div class="sizes">
            <button>Standard</button>
            <button>Mini</button>
        </div>
 <form action="addToCart.php" method="POST">

    <input type="hidden" name="id" value="1">

    <button type="submit">
        Ajouter au panier
    </button>

</form>

    </div>

</div>

   

    </div>

</section>

</body>
</html>



