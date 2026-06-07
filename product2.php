<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/product2.css">
</head>
<body>
    <header>
    <div class="logo">
        <a href="home.html">Amirati</a>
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

        <a href="panier.php" class="icon-btn">
            🛒 Panier
        </a>

        <a href="login.php" class="icon-btn">
            👤 Connexion
        </a>

    </div>

</header>
    <div class="product-container">

    <div class="gallery">

        <img id="mainImage" src="imge/Ombre Modal Hijab - Apple Noir.jpg" alt="Hijab">

        <div class="thumbnails">
            <img src="imge/noir ombre.jpg"
                 onclick="changeImage(this.src)">

            <img src="imge/brone ombre.webp"
                 onclick="changeImage(this.src)">

            <img src="imge/Ombre Modal Hijab - Apple Noir.jpg"
                 onclick="changeImage(this.src)">
        </div>

    </div>

    <div class="product-info">

        <h1>ombre hijab</h1>

        <p class="price">153 DH</p>

        <h3>Couleurs disponibles</h3>

        <div class="colors">

            <span class="color Noir"
                  onclick="changeImage('imge/noir ombre.jpg')">
            </span>

            <span class="color marron"
                  onclick="changeImage('imge/brone ombre.webp')">
            </span>

            <span class="color pink"
                  onclick="changeImage('imge/Ombre Modal Hijab - Apple Noir.jpg')">
            </span>

        </div>

        <div class="product-info">

       

        <div class="stars">
            ★★★★★
            <span>(269 Avis)</span>
        </div>

        

        <p class="description">
            Hijab élégant avec motifs d'ombtre doux.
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
<script>
    
function changeImage(image){
  document.getElementById("mainImage").src = image;
}
</script>



