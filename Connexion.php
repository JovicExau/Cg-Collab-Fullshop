<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="connexion.css">
    <title>Connexion</title>
</head>
<body>
    <form action="connexion.php" method="post" >
        <h1>Connexion</h1>
    <div class="input">
        <input required name="email" type="email" placeholder=" Email">
        <input required name="pass" type="password" placeholder="Mot de passe">
    </div>
    <p class="Inscrit"> Créer un <span><a href="inscription.php">Compte</a></span></p>
    <div style:align="center">
    <button type="submit">Connexion</button>
    </div>
</form>
<?php
include('config.php'); 
        $connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");

// ======================================== enreigistrement================================================

if (isset($_REQUEST['email'])) {
    $pass_hasher = sha1($_REQUEST['pass']);
    $email = isset($_REQUEST['email']) ? $_REQUEST['email'] : '';
    $preparation = "SELECT * FROM CLIENT WHERE EMAIL = '".$email."' AND PASSWORD = '".$pass_hasher."' ;";
    $preparation=mysqli_query($connexion,$preparation);
    while($tab=mysqli_fetch_assoc($preparation)){
        $prenom = $tab["PRENOM"];
        $id = $tab["NCLI"];
    }
    if (mysqli_num_rows($preparation) == 1) {
        session_start();
        $_SESSION['id'] = $id;
        $_SESSION['prenom'] = $prenom;
        header('Location: index.php');
    }
    if (mysqli_num_rows($preparation) == 0)
    {
        echo "Ce compte n'existe pas , veillez reesayer ...";
    }
    mysqli_close($connexion);
}


?>
</body>
</html>