<?php
session_start();
include('config.php'); 
$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
    $req=mysqli_query($connexion,"select * from categorie");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Catalogue</title>
</head>
<style type="text/css">
/* ... Autres styles ... */

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(320px,1fr) );
}

.produits_texte {
  /* Styles pour les titres de catégories (peut être personnalisé selon tes besoins) */
  font-size: 24px;
  color: #333;
  margin-bottom: 5px;
  border: 2px solid whitesmoke;
  text-align: center;
  padding: 10px;
  border-radius: 2px;
  background: #2f3640;
}

.produits_texte:hover{
  background: #414b57;
}

a{
  color: white;
  text-decoration: none;
}

</style>
<body>
    
    <section class="conteneur">
        <div class="ban">Catalogue</div>
    </section>
           

    <section class="categories-grid">
      <?php 
        $req = mysqli_query($connexion, "select * from categorie");
        while ($tab = mysqli_fetch_assoc($req)) {
          echo "<h1 class='produits_texte'>";
          echo "<a href='detail-categorie.php?cat=" . $tab["LIBELLE"] . "'>" . $tab["LIBELLE"] . "</a>";
          echo '</h1>';
        }
      ?>
    </section>


                    
           <script src="script.js"></script>
</body>
</html>