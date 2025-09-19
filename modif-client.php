<?php
session_start();
include('config.php'); 
$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
if (isset($_SESSION['id'])) {
    $preparation = "SELECT * FROM CLIENT WHERE NCLI = ".$_SESSION['id'];
    //echo $preparation;
    mysqli_query($connexion,$preparation);
}
 
$preparation=mysqli_query($connexion,$preparation);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Inscripvez-vous !</title>
</head>
<style type="text/css">
*{
	    font: 12px verdana;
}
body
{
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f5f5f5;

}

form
{
    margin-top: 60px;
    background-color: white;
    padding: 40px 40px;
 
    border-radius: 10px;
    min-width: 300px;
}

form h1
{
   color: rgb(147, 155, 34); 
   text-align: center;
}
form .input
{
    display: flex;
    flex-direction: column;
}
form .input input[type="email"], input[type="password"]
{
    padding: 10px;
    border-radius: 5px;
    border: none;
    outline: none;
    background-color: #ece9e9;
    margin-bottom: 10px;

}
form p .inscrit
{
    background-color: #bbb9b9a6;
}
span
{
    color:rgb(147, 155, 34);
    cursor: pointer;
}


form button
{
    padding: 10px 10px;
    border: none;
    outline: none;
    border-radius: 5px;
    font-size: 14px;
    color: #fff;
    background-color:rgb(147, 155, 34) ;
    cursor: pointer;
}



.wrapper{
margin-top: 50px;
margin-left: 50px;
  width: 100%;
  height: auto;
  display: flex;
}

.wrapper .left{
  width: 18%;
  background: linear-gradient(to right,rgb(59, 63, 14),rgb(81, 85, 19));
  padding: 30px 25px;
  border-top-left-radius: 5px;
  border-bottom-left-radius: 5px;
  text-align: center;
  color: #fff;
}

.wrapper .left .img{
  margin-bottom: 10px;
  margin-left: 35px;
  background-color: white;
  width:70%;
  height:130px;
}

.wrapper .left h4{
  margin-bottom: 10px;
}

.wrapper .left p{
  font-size: 12px;
}

.wrapper .right{
  width: 65%;
  background: #fff;
  padding: 30px 25px;
  border-top-right-radius: 5px;
  border-bottom-right-radius: 5px;
}

.wrapper .right .info,
.wrapper .right .projects{
  margin-bottom: 25px;
}

.wrapper .right .info h3,
.wrapper .right .projects h3{
    margin-bottom: 15px;
    margin-left: 300px;
    padding-bottom: 1px;
    color: #353c4e;
  text-transform: uppercase;
  letter-spacing: 5px;
}


.wrapper .right .info_data .data,
.wrapper .right .projects_data .data{
  width: 45%;
  padding-right: 54%;
    border-bottom: 1px solid #e0e0e0;
}



.wrapper .right .info_data .data h4,
.wrapper .right .projects_data .data h4{
    color: #353c4e;
    margin-bottom: 5px;
}

.wrapper .right .info_data .data p,
.wrapper .right .projects_data .data p{
  font-size: 13px;
  margin-bottom: 10px;
  color: #919aa3;
}

.wrapper .social_media ul{
  display: flex;
}

.wrapper .social_media ul li{
  width: 60px;
  height: 45px;
  background: linear-gradient(to right,rgb(59, 63, 14),rgb(81, 85, 19));
  margin-right: 10px;
  border-radius: 5px;
  text-align: center;
  line-height: 45px;
}

.wrapper .social_media ul li a{
  color :#fff;
  display: block;
  text-decoration: none;
  font-size: 16px;
}
</style>
<body>
	<form action="modif-client.php" method="post" enctype="multipart/form-data">
	<table>
		<tbody>
			<tr>
				<td>Nom :</td>
				<td><input required type="text" name="nom" value="<?php 
                while($tab=mysqli_fetch_assoc($preparation)){
                    echo $tab["NOM"];
                ?>" >
                </td>
			<tr>
			</tr>
				<td>Prenom :</td>
				<td><input required type="text" name="prenom" value="<?php echo $tab["PRENOM"]; ?>"></td>
			</tr>
			<tr>
				<td>Adresse électronique :</td>
				<td><input type="email" name="email" value="<?php echo $tab["EMAIL"]; ?>"></td>
				
			</tr>
			<tr>
				<td>Telephone :</td>
				<td><input type="tel" name="tel" value="<?php echo $tab["TELEPHONE"]; ?>"></td>
			</tr>
			<tr>
				<td>Adresse :</td>
				<td><input required type="text" name="ad" value="<?php echo $tab["ADRESSE"]; ?>"></td>
			</tr>
			<tr>
				<td>Genre :</td>
				<td>
				<select name="sexe">
					<option value="">selectionner un genre</option>
				    <option value="M">Homme</option>
				    <option value="F">Femme</option>
				    <option value="X">Non binaire</option>
			    </select>
			</td>
			</tr>
			<tr>
				<td>Photo de profil :</td>
				<td><input required type="file" name="monfichier" value="<?php
                    echo "<img class='img' src=".$tab["PHOTO"].'>'; ?>" ></td>
			</tr>
			<tr>
				<td>Mot de passe :</td>
				<td>
                    <input required type="text" name="pass" value="<?php echo $tab["PASSWORD"]; } ?>">
                </td>
			</tr>
			<tr>
				<td><input type="reset" value="annuler"></td>
				<td><input type="submit" value="modifier"></td>
			</tr>
		</tbody>
	</table>
</form>
<a href="connexion.php">connexion</a>

<?php

// Testons si le fichier a bien été envoyé et s'il n'y a pasd'erreur
if (isset($_FILES['monfichier']) AND $_FILES['monfichier']['error'] == 0)
{
    // Testons si le fichier n'est pas trop gros
    if ($_FILES['monfichier']['size'] <= 1000000)
    {
        // Testons si l'extension est autorisée
        $infosfichier = pathinfo($_FILES['monfichier']['name']);
        $extension_upload = $infosfichier['extension'];
        $extensions_autorisees = array('jpg', 'jpeg', 'gif','png');

        if (in_array($extension_upload,$extensions_autorisees))
        {
            // On peut valider le fichier et le stocker définitivement
            move_uploaded_file($_FILES['monfichier']['tmp_name'], 'image/client/' . basename($_FILES['monfichier']['name']));
            echo "Inscription réussi  !";
            // echo "L'envoi a bien été effectué !";
            // echo " <img style='width:100px ; height:auto ;' src='images/clients/" . $_FILES['monfichier']['name'] . "'>";
            // echo "<a href='images/clients/" . $_FILES['monfichier']['name'] . "'>cliquez ici</a>";
            // echo "le nom de la photo : " . $_FILES['monfichier']['name'] . " ";

        }
    }
}

// ======================================== enreigistrement ================================================

if (isset($_REQUEST['nom'])) {
	$genre = $_REQUEST['sexe'];
	$pass_hasher = sha1($_REQUEST['pass']);
	$nom = isset($_REQUEST['nom']) ? $_REQUEST['nom'] : '';
	$prenom = isset($_REQUEST['prenom']) ? $_REQUEST['prenom'] : '';
	$email = isset($_REQUEST['email']) ? $_REQUEST['email'] : '';
	$tel = isset($_REQUEST['tel']) ? $_REQUEST['tel'] : '';
	$ad = isset($_REQUEST['ad']) ? $_REQUEST['ad'] : '';
	$profil = $_FILES['monfichier']['name'];
	$preparation = "UPDATE client SET NOM = '".$nom."', PRENOM = '".$prenom."', ADRESSE = '".$ad."', EMAIL = '".$email."', PASSWORD = '".$pass_hasher."', TELEPHONE = '".$tel."', PHOTO = '".$profil."', SEXE = '".$genre."' WHERE NCLI = ".$_SESSION['id'].";";
	echo $preparation;
$req=mysqli_query($connexion,$preparation);
}

?>
</body>
</html>