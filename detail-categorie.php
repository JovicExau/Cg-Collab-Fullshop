<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style type="text/css">
/*.carte{
    border: 2px solid black;
    width: 250px;
}
.carte img{
    width: 250px;
    height: auto;
}*/
.produits
{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(320px,1fr) );
}

.produits .carte
{
    width: 240px;
    background: rgba(255, 255, 255, 0.781) ;
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    border-radius: 5px;
    margin-bottom: 20px;
}

.produits .carte img
{
    height: 150px;
    width: 100%;
    
}

.produits .carte .desc
{
      padding: 5px 20px;
      font-size: 15px;
      color: rgba(0, 0, 0, 0.205) ;
}
.produits .carte .titre
{
    font-weight: 900;
    font-size: 18px;
    color: rgba(0, 0, 0, 0.945) ;
    padding: 5 20px;
}

.produits .carte .box
{
    display: flex;
    justify-content: space-betwen;
    align-items: center;
    padding: 10px;
}
.produits .carte .prix
{
    color: rgb(147, 155, 34);
    font-size: 20px;
    font-weight: bold; 
}
.produits .carte .achat
{
    font-size: 13px;
    font-weight: 900;
    color: rgb(147, 155, 34);
    padding: 10px 18px;
    border-radius: 8px;
    margin-left: 40px;

}
.produits .carte .box .achat:hover
{
   cursor: pointer; 
   background: black;
   color: white;
}
</style>
<body>

<?php 
include('config.php'); 
$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
$cat = $_GET["cat"]; // la categorie dont on affiche le contenu

$p = "select ncat from categorie where libelle = '".$cat."';";
$r=mysqli_query($connexion,$p);
if(mysqli_num_rows($r)==1){
    echo "l'indentifiant de la categorie est : ";

    while($t=mysqli_fetch_assoc($r)){
        echo $t["ncat"];
        $idcat=$t["ncat"];
        }
    $preparation1 = "select * from produit where ncat =".$idcat;
    $req1=mysqli_query($connexion,$preparation1);
    echo "<p> liste des produits de la categorie ".$cat."</p>";
    echo "<div class='produits'>";
    while($tab=mysqli_fetch_assoc($req1)){

        if($tab["QSTOCK"] >= 0){
            $preparation2 = "select * from produit where npro =".$tab["NPRO"];
            ?>
        
            <div class="carte">
                <div class="img">
                <?php 
                echo "<img class='img' src='image/produit/".$tab["IMAGE1"]."'>"; ?>
                </div>
                <div class="desc"> <?php echo $tab["DESCRIPTION"]; ?></div>
                <div class="titre"><?php echo "<a href='detail-produit.php?prod=".$tab["LIBELLE"]."'>". $tab["LIBELLE"]."</a>"; ?></div>
                <div class="box">
                <div class="prix"><?php echo $tab["PRIX"]; ?> XAF</div>
                <button class="achat"><?php echo "<a href='achat-produit.php?idprod=".$tab["NPRO"]."'>acheter</a>" ?></button>    
                </div>
            </div>
            <?php 
             
        }
    }echo "</div> ";

}
    else echo "categorie inconnu ou inhexistant";

?>
</body>
</html>
