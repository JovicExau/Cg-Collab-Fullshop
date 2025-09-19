<?php
session_start();
include('config.php'); 

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Site de revente</title>
</head>
<style type="text/css">
    .recherche{
/*        background-color: white;*/
    }
    .recherche h1{
        color: white;
/*        background-color: white;*/
    }
</style>
<body>
   <nav class="navbar">
<div class="logo"><h1> Full-Shop</h1> </div>
<div class="recherche">
    <form action="index.php" method="post">
        <input type="search" name="mot_cle" placeholder="Rechercher ici"> <button type="submit" class="fa-solid fa-magnifying-glass"></button>
    </form>

</div>
<ul class="menu">
    <li><a href="#" class="active"> <i  class="fa-solid fa-house "></i>Accueil</a></li>
    <li><a href="Catalogue2.php"><i class="fa-solid fa-book"></i>Catalogue</a></li>
    <?php
    if (isset($_SESSION['id'])) {
            echo "<li class='id'><a href='Profil.php'><i class='fa-solid fa-user'></i>".$_SESSION['prenom']."</a></li>";
            echo "<li><a href='deconnexion.php'><i class='fa-solid fa-right-from-bracket'></i></a></li>";
        }
        else{
            echo "<li><a href='connexion.php'>Connexion</a></li>";
        }
    ?>
</ul>
   </nav>
<?php

    $connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
    if (isset($_REQUEST['mot_cle'])) {
        $mot_cle = $_REQUEST['mot_cle'];
        $preparation = "SELECT * FROM produit WHERE LIBELLE LIKE '%".$mot_cle."%' OR DESCRIPTION LIKE '%".$mot_cle."%' ;";
        echo "<section class='section_produits'>";
        echo "<div class='recherche'>";
        echo "<h1 class'produits_texte1'>Resultat(s) de la recherche : ".$mot_cle."</h1>";
        echo "<div class='produits'>";
            
        $req1=mysqli_query($connexion,$preparation);

    while($tab=mysqli_fetch_assoc($req1)){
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
                <button class="achat"><?php echo "<a href='achat-produit.php?idprod=".$tab['NPRO']."'>acheter</a>"; ?></button>    
                </div>
            </div>
        
  <?php
        
        }  

     ?>

            
        </div>
    </div>
    </section>
            <?php
            }
?>

   <section class="content">
        <h1>Nouveautés</h1>
        <p >Nouveau catalogue</p>
        <button>decouvrir</button>
   </section>


    <h1 class="produits_texte">
     Produits les plus recherchés
    </h1>
 
    <section class="section_produits">
        <div class="produits">
            <div class="carte">
                <div class="img"> <img src="Carte1.png" ></div>
                <div class="desc"> BNA</div>
                <div class="titre">Imagination</div>
                <div class="box">
                <div class="prix">5000 frs</div>
                <button class="achat"> Acheter</button>    
                </div>
            </div>
            <div class="carte">
                <div class="img"> <img src="Carte2.jpg" ></div>
                <div class="desc"> BNA</div>
                <div class="titre">Imagination</div>
                <div class="box">
                <div class="prix">5000 frs</div>
                <button class="achat"> Acheter</button>    
                </div>
            </div>
            <div class="carte">
                <div class="img"> <img src="Carte3.jpg" ></div>
                <div class="desc"> BNA</div>
                <div class="titre">Imagination</div>
                <div class="box">
                <div class="prix">5000 frs</div>
                <button class="achat"> Acheter</button>    
                </div>
            </div>
            <div class="carte">
                <div class="img"> <img src="Carte4.jpg" ></div>
                <div class="desc"> BNA</div>
                <div class="titre">Imagination</div>
                <div class="box">
                <div class="prix">5000 frs</div>
                <button class="achat"> Acheter</button>    
                </div>
            </div>
            <div class="carte">
                <div class="img"> <img src="carte5.jpg" ></div>
                <div class="desc"> BNA</div>
                <div class="titre">Imagination</div>
                <div class="box">
                <div class="prix">5000 frs</div>
                <button class="achat"> Acheter</button>    
                </div>
            </div>
            <div class="carte">
                <div class="img"> <img src="Carte6.jpg" ></div>
                <div class="desc"> BNA</div>
                <div class="titre">Imagination</div>
                <div class="box">
                <div class="prix">5000 frs</div>
                <button class="achat"> Acheter</button>    
                </div>
            </div>
            
        </div>
    </section>
    <h1 class="produits_texte">
        Derniers ajouts
    </h1>
    <section class="section_produits">
        <div class="produits">

    <?php 
    $connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
    $preparation1 = "select * from produit where DAY(NOW()) - DAY(date_ajout) < 7;" ;
    $req1=mysqli_query($connexion,$preparation1);

    while($tab=mysqli_fetch_assoc($req1)){
            $preparation2 = "select * from produit where npro =".$tab["NPRO"];
            $req=mysqli_query($connexion,$preparation2);
  ?>
            <div class="carte">
                <div class="img">
                <?php 
                echo "<img class='img' src='image/produit/".$tab["IMAGE1"]."'>"; ?>
                </div>
                <div class="titre"><?php echo "<a href='detail-produit.php?prod=".$tab["LIBELLE"]."'>". $tab["LIBELLE"]."</a>"; ?></div>
                <div class="box">
                <div class="prix"><?php echo $tab["PRIX"]; ?> XAF</div>
                <button class="achat"><?php echo "<a href='achat-produit.php?idprod=".$tab['NPRO']."'>acheter</a>"; ?></button>    
                </div>
            </div>
  <?php
        
        }  

     ?>

            
        </div>
    </section>

    <footer class="sticky-footer">
        <ul>
            <li><a href="#">Accueil</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">A Propos</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <p> © Copyright LUCA - HACKER BOOM - THE GAME 2023</p>
    </footer>
</body>
</html>