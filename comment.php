<?php
session_start();
include('config.php'); 
// echo $_SESSION['id'];
// echo $_POST['prod'];
$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
if (isset($_POST['comment'])) {
    $preparation = "INSERT INTO COMMENTAIRE(NCLI, NPRO, CONTENU ) VALUES(".$_SESSION['id'].",".$_POST['prod'].",'".$_POST['comment']."');";
    // echo $preparation;
    mysqli_query($connexion,$preparation);
}
// header('Location: detail-produit.php');
?>
<button onclick="rtn()">Retourner</button>
<script>
	function rtn() {
	   window.history.back();
	}
</script>

<?php 
$req = "SELECT * FROM commentaire INNER JOIN client ON commentaire.NCLI = client.NCLI WHERE NPRO = ".$_POST['prod'].";";
$preparation1=mysqli_query($connexion,$req);
while($tab=mysqli_fetch_assoc($preparation1)){
 ?>
 	<table>
		<tbody>
			<tr>
				<td><?php echo $tab["NOM"]." ".$tab["PRENOM"]; ?></td>
				<td><?php echo $tab["CONTENU"]; ?></td>
			</tr>
		</tbody>
	</table>
<?php 
}
 ?>