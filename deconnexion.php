<?php
session_start();
session_destroy();
//echo "En cours de deconnexion ...";
//sleep(2);
header('Location: index.php');
?>

