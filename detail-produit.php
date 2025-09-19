<?php
session_start();
include('config.php'); 
?>
<?php 
$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
    
if (isset($_GET["prod"])) {
    $prod = $_GET["prod"];
$p = "select npro from produit where libelle = '".$prod."';";
$r=mysqli_query($connexion,$p);
    while($t=mysqli_fetch_assoc($r)){
        //echo $t["npro"];
        $idprod=$t["npro"];
        }

    $preparation = "select * from produit where npro =".$idprod;
    $req=mysqli_query($connexion,$preparation);
}
if (isset($_GET["nprod"])) {
    $idprod = $_GET["nprod"];
    $preparation = "select * from produit where npro =".$idprod;
    $req=mysqli_query($connexion,$preparation);
}


    //echo "<p> detail du produit : ".$prod."</p>";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nom de l'article - Site de Vente</title>
  <link rel="stylesheet" href="styles.css">
</head>
<style type="text/css">
    body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f2f2f2;
}

.container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  background-color: #fff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

h1 {
  font-size: 28px;
  margin-bottom: 20px;
  color: #333;
}

.product-details {
  display: flex;
  flex-wrap: wrap;
}

.image {
  flex: 1 1 50%;
  padding-right: 20px;
}

.image img {
  max-width: 100%;
  height: auto;
  display: block;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.description {
  flex: 1 1 50%;
}

.description p {
  margin-bottom: 10px;
  color: #555;
  line-height: 1.6;
}

.price {
  font-size: 24px;
  font-weight: bold;
  color: #4CAF50;
}

.availability {
  font-size: 16px;
  color: #333;
}

.button-container {
  margin-top: 20px;
}
textarea{
    resize: none;
}
button {
  padding: 10px 20px;
  background-color: #4CAF50;
  color: #fff;
  border: none;
  cursor: pointer;
  font-size: 16px;
  border-radius: 5px;
}

button:hover {
  background-color: #45a049;
}

.comments {
  margin-top: 30px;
  height: 500px;
  overflow-y: scroll;
}

.comments h2 {
  font-size: 24px;
  margin-bottom: 10px;
  color: #333;
}

.comment-list {
  list-style-type: none;
  padding: 0;
}

.comment {
  margin-bottom: 20px;
  border: 1px solid #ddd;
  padding: 10px;
  border-radius: 5px;
}

.user-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.user-name {
  font-weight: bold;
}

.comment-date {
  color: #777;
}

.comment-text {
  color: #555;
  line-height: 1.6;
}

</style>

<body>
  <div class="container">
    <h1>Nom de l'article : <?php 
        while($tab=mysqli_fetch_assoc($req)){
        echo $tab["LIBELLE"]; ?></h1>
    <div class="product-details">
      <div class="image">
        <?php 
        echo "<img class='img' src='image/produit/".$tab["IMAGE1"]."'>"; ?>
      </div>
      <div class="description">
        <h1>Description de l'article:</h1>
        <p><?php 
                echo $tab["DESCRIPTION"];
             ?>
           
        </p>
        <p class="price">
          Prix: <?php echo $tab["PRIX"]; ?> XAF
        </p>
        <p class="availability">
          Disponibilité: <?php echo $tab["QSTOCK"];
          } ?>
        </p>
        <div class="button-container">
          <button><?php echo "<a href='achat-produit.php?idprod=".$idprod."'>acheter</a>" ?></button>
        </div>
      </div>
    </div>

    <!-- Commentaires du produit -->
    <div class="comments">
      <h2>Commentaires</h2>
      <ul class="comment-list">
        <?php
        $req = "SELECT * FROM commentaire INNER JOIN client ON commentaire.NCLI = client.NCLI WHERE NPRO = ".$idprod." ORDER BY `DATE` DESC;";
        $preparation1=mysqli_query($connexion,$req);
        while($tab=mysqli_fetch_assoc($preparation1)){
         ?>
        <li class="comment">
          <div class="user-info">
            <span class="user-name"><?php echo $tab["PRENOM"]." ".$tab["NOM"]; ?></span>
            <span class="comment-date"><?php echo $tab["DATE"]; ?></span>
          </div>
          <p class="comment-text"><?php echo $tab["CONTENU"]; ?></p>
        </li>
            
<?php

}echo "<hr>";


?>
      </ul>
    </div>
    <form action="comment.php" method="post">
        <textarea rows="10" cols="50" required name="comment"></textarea>
        <?php echo "<input name='prod' type='hidden' value=".$idprod.">"; ?>
        <button class="button-container" type="submit">commenter</button>
    </form>
  </div>
</body>
</html>
<?php 

 ?>
