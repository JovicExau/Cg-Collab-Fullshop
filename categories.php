
        <?php 
        include('config.php'); 
        $connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) or die("Couldn't connect to MySQL");

        $req=mysqli_query($connexion,"select * from categorie");
        echo "<p> liste des categories</p>";
        echo '<ul>';
        while($tab=mysqli_fetch_assoc($req)){
            
                echo '<li>';
                    echo "<a href='detail-categorie.php?cat=".$tab["LIBELLE"]."'>". $tab["LIBELLE"]."</a> \n ";
                echo '</li>';
                }
        echo '</ul>';
        echo '<hr>';
        echo $nbr_resultats=mysqli_num_rows($req)." resultat(s) ";
        mysqli_close($connexion);
?>