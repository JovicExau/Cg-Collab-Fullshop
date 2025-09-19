<?php
session_start();
include('config.php'); 
$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
if (isset($_SESSION['id'])) {
    $preparation = "SELECT * FROM CLIENT WHERE NCLI = ".$_SESSION['id'];
    //echo $preparation;
    mysqli_query($connexion,$preparation);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Profil Client</title>
<link rel="stylesheet" href="connexion.css">
<body>
    
<script src="https://kit.fontawesome.com/b99e675b6e.js"></script>

<?php 
$preparation=mysqli_query($connexion,$preparation);
?>

<div class="wrapper">
    <div class="left">
        <div >
            <?php 
            while($tab=mysqli_fetch_assoc($preparation)){
             echo "<img class='img' src='image/client/".$tab["PHOTO"]."'>";
             ?>
        </div>
        <h4>
            <?php echo $tab["NOM"]." ".$tab["PRENOM"]; ?>
        </h4>
        <hr>
        <?php 
        echo "IP-ADRESS : ".$_SERVER['REMOTE_ADDR'];
        //echo "OS : ".$_SERVER['HTTP_USER_AGENT'];
         ?>
    </div>
    <div class="right">
        <div class="info">
            <h3>Information</h3>
            <hr>
            <div class="info_data">
                 <div class="data">
                    <h4>Email</h4>
                    <p>
                        <?php echo $tab["EMAIL"]; ?>
                    </p>
                 </div>
                 <div class="data">
                   <h4>Telephone</h4>
                    <p>

            <?php echo $tab["TELEPHONE"]; ?>
                    </p>
                </div>
                    <div class="data">
                        <h4>Adresse</h4>
                         <p>
                            <?php echo $tab["ADRESSE"]; ?>
                         </p>
                        </div>
                         <div class="data">
                            <h4>genre</h4>
                             <p>
                                <?php echo $tab["SEXE"]; }?>
                             </p>
              </div>
            </div>
        </div>
      
      <div class="projects">
            <h3>Historiques</h3>
             <hr>
             <?php 

                $req = "SELECT * FROM commande INNER JOIN client ON commande.NCLI = client.NCLI WHERE commande.NCLI = ".$_SESSION['id']." ORDER BY `DATECOM` DESC;";
                $req=mysqli_query($connexion,$req);
              ?>
            <div class="projects_data">
                 <div class="data">
                    <h4>Commande</h4>
                    </p>
                    <?php
                        while($tab=mysqli_fetch_assoc($req)){
                        //echo "<p>".$tab["NCOM"]." ".$tab["NPRO"]." ".$tab["DATECOM"]."</p>";
                        echo "<i>Numero de la commande ".$tab["NCOM"]." </i>"."<a href='detail-produit.php?nprod=".$tab["NPRO"]."'> numero du produits ". $tab["NPRO"]."</a> <i> Date de la commande ".$tab["DATECOM"]."</i>"; }
                     ?>
                 </div>
            </div>
        </div>
      
        <div class="social_media">
            <ul>
              <li><a href="modif-client.php"><i >Modifier</i></a></li>
<!--               <li><a href="#"><i >Signaler</i></a></li>
              <li><a href="#"><i >Bloquer</i></a></li> -->
          </ul>
      </div>
    </div>
</div>
</body>
</html>
