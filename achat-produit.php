<?php 
session_start();
include('config.php'); 
if (!isset($_SESSION['id'])) {
    header('Location: Connexion.php');
}
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");
$idprod = $_GET["idprod"]; // le produit que l'on va acheter

  ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saisie du Nombre de Produits pour la Commande</title>
</head>
<body>
  <h2>Saisie du Nombre de Produits pour la Commande</h2>

  <form action="" method="post">
    <label for="quantite">Nombre de Produits :</label>
    <input type="number" id="quantite" name="quantite" required value="1">
    <input type="submit" name="submit" value="Valider">
  </form>

  <?php
  // Vérifier si le formulaire a été soumis
  if (isset($_POST['submit'])) {
    // Récupérer la quantité saisie par l'utilisateur
    $quantite = intval($_POST['quantite']);

    // Vérifier si la quantité est valide (supérieure à zéro)
    if ($quantite > 0) {

      // Insertion de la quantité dans la base de données
      $query = "INSERT INTO commande (NCLI,NPRO,QCOM) VALUES (".$_SESSION['id'].",".$idprod.",".$quantite.");";
      $result = mysqli_query($conn, $query);

      // Vérifier si l'insertion a réussi
      if ($result) {
        echo "La quantité a été insérée avec succès dans la base de données.";
      } else {
        echo "Erreur lors de l'insertion de la quantité dans la base de données : " . mysqli_error($conn);
      }

      // Fermer la connexion à la base de données
      mysqli_close($conn);
    } else {
      echo "Veuillez saisir un nombre valide de produits (supérieur à zéro).";
    }
  }
  ?>
</body>
</html>
